<?php
session_start();

// Silencia os erros de notice para não quebrar o JSON em produção
error_reporting(E_ALL & ~E_NOTICE);

// --- CONFIGURAÇÃO DO BANCO DE DADOS ---
$servername = "localhost";
$username   = "u354191539_lucasramos";
$password   = "Dark@129070";
$dbname     = "u354191539_appenvase";

// --- LÓGICA DO BACKEND (API) ---
if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    $action = $_GET['action'];
    $public_actions = ['login', 'register', 'reset_password'];

    // Autenticação para ações não públicas
    if (!in_array($action, $public_actions) && !isset($_SESSION['user_id']) && $action !== 'checkSession') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Acesso não autorizado. Por favor, faça login novamente.']);
        exit;
    }

    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");

    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro de conexão com o banco de dados.']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    switch ($action) {
        case 'checkSession':
            if (isset($_SESSION['user_id'])) {
                echo json_encode([
                    'success' => true,
                    'user' => [ 'name' => $_SESSION['name'], 'role' => $_SESSION['role'], 'username' => $_SESSION['username'] ]
                ]);
            } else { echo json_encode(['success' => false]); }
            break;

        case 'login':
            $user = $input['username'];
            $pass = $input['password'];
            $stmt = $conn->prepare("SELECT id, username, name, role, password FROM users WHERE username = ?");
            $stmt->bind_param("s", $user);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($user_data = $result->fetch_assoc()) {
                if ($pass === $user_data['password']) { // Em produção, use password_verify()
                    $_SESSION['user_id'] = $user_data['id'];
                    $_SESSION['username'] = $user_data['username'];
                    $_SESSION['name'] = $user_data['name'];
                    $_SESSION['role'] = $user_data['role'];
                    echo json_encode(['success' => true, 'user' => ['username' => $user_data['username'], 'name' => $user_data['name'], 'role' => $user_data['role']]]);
                } else {
                    http_response_code(401); echo json_encode(['success' => false, 'message' => 'Usuário ou senha inválidos.']);
                }
            } else {
                http_response_code(401); echo json_encode(['success' => false, 'message' => 'Usuário ou senha inválidos.']);
            }
            $stmt->close();
            break;

        case 'logout':
            session_destroy();
            echo json_encode(['success' => true]);
            break;

        case 'register':
            $name = $input['name']; $user = $input['username']; $pass = $input['password'];
            $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $stmt_check->bind_param("s", $user);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Este nome de usuário já existe.']);
            } else {
                $stmt_insert = $conn->prepare("INSERT INTO users (name, username, password, role) VALUES (?, ?, ?, 'evaluator')");
                $stmt_insert->bind_param("sss", $name, $user, $pass);
                if ($stmt_insert->execute()) { echo json_encode(['success' => true, 'message' => 'Usuário criado com sucesso!']); }
                else { echo json_encode(['success' => false, 'message' => 'Erro ao criar usuário.']); }
                $stmt_insert->close();
            }
            $stmt_check->close();
            break;

        case 'reset_password':
            echo json_encode(['success' => true, 'message' => 'Se o usuário existir, um e-mail de redefinição foi enviado.']);
            break;

        case 'getSamples':
            $sql = "SELECT s.id, s.codigo, s.nome, s.fornecedor, s.lote, s.dataChegada, a.id as assessment_id, a.avaliador, a.status, a.dataAvaliacao, a.decante, a.semelhancaQualitativa, a.olfativoAgradavel, a.semelhanca, a.fixacao, a.projecao, a.agradabilidade, a.equilibrio, a.comentario_semelhanca, a.comentario_fixacao, a.comentario_projecao, a.comentario_agradabilidade, a.comentario_equilibrio FROM samples s LEFT JOIN assessments a ON s.id = a.sample_id ORDER BY s.dataChegada DESC, s.id DESC";
            $result = $conn->query($sql);
            $samples = [];
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $sampleId = $row['id'];
                    if (!isset($samples[$sampleId])) {
                        $samples[$sampleId] = ['id' => (int)$row['id'],'codigo' => $row['codigo'],'nome' => $row['nome'],'fornecedor' => $row['fornecedor'],'lote' => $row['lote'],'dataChegada' => $row['dataChegada'],'assessments' => []];
                    }
                    if ($row['assessment_id']) {
                        $samples[$sampleId]['assessments'][] = [
                            'id' => (int)$row['assessment_id'],'avaliador' => $row['avaliador'],'status' => $row['status'],'dataAvaliacao' => $row['dataAvaliacao'],
                            'comparativo' => ['decante' => $row['decante'],'semelhancaQualitativa' => $row['semelhancaQualitativa'], 'olfativoAgradavel' => $row['olfativoAgradavel']],
                            'criterios' => ['semelhanca' => (int)$row['semelhanca'],'fixacao' => (int)$row['fixacao'],'projecao' => (int)$row['projecao'],'agradabilidade' => (int)$row['agradabilidade'],'equilibrio' => (int)$row['equilibrio']],
                            'comentarios' => ['semelhanca' => $row['comentario_semelhanca'], 'fixacao' => $row['comentario_fixacao'],'projecao' => $row['comentario_projecao'], 'agradabilidade' => $row['comentario_agradabilidade'],'equilibrio' => $row['comentario_equilibrio']]
                        ];
                    }
                }
            }
            echo json_encode(['success' => true, 'samples' => array_values($samples)]);
            break;

        case 'addSample':
            $conn->begin_transaction();
            try {
                $stmt = $conn->prepare("INSERT INTO samples (codigo, nome, fornecedor, lote, dataChegada) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $input['codigo'], $input['nome'], $input['fornecedor'], $input['lote'], $input['dataChegada']);
                $stmt->execute();
                $sampleId = $conn->insert_id;
                $stmt->close();
                $stmt_assessment = $conn->prepare("INSERT INTO assessments (sample_id, avaliador, status) VALUES (?, ?, 'Pendente')");
                $evaluators = ['Verônica', 'Dhanda', 'Duda'];
                foreach ($evaluators as $evaluator) {
                    $stmt_assessment->bind_param("is", $sampleId, $evaluator);
                    $stmt_assessment->execute();
                }
                $stmt_assessment->close();
                $conn->commit();
                echo json_encode(['success' => true, 'message' => 'Demanda gerada com sucesso!']);
            } catch (mysqli_sql_exception $exception) {
                $conn->rollback();
                http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao criar demanda: ' . $exception->getMessage()]);
            }
            break;

        case 'saveAssessment':
            $isManager = isset($input['isManagerEdit']) && $input['isManagerEdit'] === true;
            
            if ($input['comparativo']['olfativoAgradavel'] === 'Não') {
                foreach ($input['criterios'] as $key => &$value) { $value = 0; }
                $input['comentarios']['agradabilidade'] = 'Reprovado na análise olfativa inicial.';
            }

            if ($isManager) {
                $stmt = $conn->prepare("UPDATE assessments SET decante=?, semelhancaQualitativa=?, olfativoAgradavel=?, semelhanca=?, fixacao=?, projecao=?, agradabilidade=?, equilibrio=?, comentario_semelhanca=?, comentario_fixacao=?, comentario_projecao=?, comentario_agradabilidade=?, comentario_equilibrio=? WHERE sample_id=? AND avaliador=?");
                $stmt->bind_param("ssssiiiisssssis", $input['comparativo']['decante'], $input['comparativo']['semelhancaQualitativa'], $input['comparativo']['olfativoAgradavel'], $input['criterios']['semelhanca'], $input['criterios']['fixacao'], $input['criterios']['projecao'], $input['criterios']['agradabilidade'], $input['criterios']['equilibrio'], $input['comentarios']['semelhanca'], $input['comentarios']['fixacao'], $input['comentarios']['projecao'], $input['comentarios']['agradabilidade'], $input['comentarios']['equilibrio'], $input['sampleId'], $input['avaliador']);
            } else {
                $stmt = $conn->prepare("UPDATE assessments SET status='Concluído', dataAvaliacao=CURDATE(), decante=?, semelhancaQualitativa=?, olfativoAgradavel=?, semelhanca=?, fixacao=?, projecao=?, agradabilidade=?, equilibrio=?, comentario_semelhanca=?, comentario_fixacao=?, comentario_projecao=?, comentario_agradabilidade=?, comentario_equilibrio=? WHERE sample_id=? AND avaliador=?");
                $stmt->bind_param("ssssiiiisssssis", $input['comparativo']['decante'], $input['comparativo']['semelhancaQualitativa'], $input['comparativo']['olfativoAgradavel'], $input['criterios']['semelhanca'], $input['criterios']['fixacao'], $input['criterios']['projecao'], $input['criterios']['agradabilidade'], $input['criterios']['equilibrio'], $input['comentarios']['semelhanca'], $input['comentarios']['fixacao'], $input['comentarios']['projecao'], $input['comentarios']['agradabilidade'], $input['comentarios']['equilibrio'], $input['sampleId'], $input['avaliador']);
            }
            if ($stmt->execute()) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao salvar avaliação.']);
            }
            $stmt->close();
            break;

        case 'deleteSample':
            $stmt = $conn->prepare("DELETE FROM samples WHERE id = ?");
            $stmt->bind_param("i", $input['id']);
            if ($stmt->execute()) { echo json_encode(['success' => true]); }
            else { http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao deletar amostra.']); }
            $stmt->close();
            break;

        case 'getDecants':
            $result = $conn->query("SELECT id, name, gender, status FROM decants ORDER BY gender, name ASC");
            echo json_encode(['success' => true, 'decants' => $result->fetch_all(MYSQLI_ASSOC)]);
            break;

        case 'addDecant':
            $stmt = $conn->prepare("INSERT INTO decants (name, gender, status) VALUES (?, ?, 'Suficiente')");
            $stmt->bind_param("ss", $input['name'], $input['gender']);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'id' => $conn->insert_id]);
            } else {
                http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao adicionar decant.']);
            }
            $stmt->close();
            break;

        case 'updateDecant':
            $stmt = $conn->prepare("UPDATE decants SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $input['status'], $input['id']);
            if ($stmt->execute()) {
                if ($input['status'] === 'Insuficiente') {
                    $name_stmt = $conn->prepare("SELECT name FROM decants WHERE id = ?");
                    $name_stmt->bind_param("i", $input['id']);
                    $name_stmt->execute();
                    if ($name_row = $name_stmt->get_result()->fetch_assoc()) {
                        $product_name = $name_row['name'];
                        $check_stmt = $conn->prepare("SELECT id FROM purchase_demands WHERE product_name = ? AND source = 'Decant' AND status = 'Pendente'");
                        $check_stmt->bind_param("s", $product_name);
                        $check_stmt->execute();
                        if ($check_stmt->get_result()->num_rows === 0) {
                            $insert_stmt = $conn->prepare("INSERT INTO purchase_demands (product_name, source) VALUES (?, 'Decant')");
                            $insert_stmt->bind_param("s", $product_name);
                            $insert_stmt->execute();
                            $insert_stmt->close();
                        }
                        $check_stmt->close();
                    }
                    $name_stmt->close();
                }
                echo json_encode(['success' => true]);
            } else {
                http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao atualizar decant.']);
            }
            $stmt->close();
            break;

        case 'deleteDecant':
            $stmt = $conn->prepare("DELETE FROM decants WHERE id = ?");
            $stmt->bind_param("i", $input['id']);
            $stmt->execute();
            echo json_encode(['success' => true]);
            $stmt->close();
            break;

        case 'getGradeLoja':
            $result = $conn->query("SELECT id, name, gender, status FROM grade_loja ORDER BY gender, name ASC");
            echo json_encode(['success' => true, 'gradeLoja' => $result->fetch_all(MYSQLI_ASSOC)]);
            break;

        case 'addGradeLoja':
            $stmt = $conn->prepare("INSERT INTO grade_loja (name, gender, status) VALUES (?, ?, 'Contém')");
            $stmt->bind_param("ss", $input['name'], $input['gender']);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'id' => $conn->insert_id]);
            } else {
                http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao adicionar item.']);
            }
            $stmt->close();
            break;

        case 'updateGradeLoja':
            $stmt = $conn->prepare("UPDATE grade_loja SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $input['status'], $input['id']);
            if ($stmt->execute()) {
                if ($input['status'] === 'Não Contém') {
                    $name_stmt = $conn->prepare("SELECT name FROM grade_loja WHERE id = ?");
                    $name_stmt->bind_param("i", $input['id']);
                    $name_stmt->execute();
                    if ($name_row = $name_stmt->get_result()->fetch_assoc()) {
                        $product_name = $name_row['name'];
                        $check_stmt = $conn->prepare("SELECT id FROM purchase_demands WHERE product_name = ? AND source = 'Grade de Loja' AND status = 'Pendente'");
                        $check_stmt->bind_param("s", $product_name);
                        $check_stmt->execute();
                        if ($check_stmt->get_result()->num_rows === 0) {
                            $insert_stmt = $conn->prepare("INSERT INTO purchase_demands (product_name, source) VALUES (?, 'Grade de Loja')");
                            $insert_stmt->bind_param("s", $product_name);
                            $insert_stmt->execute();
                            $insert_stmt->close();
                        }
                        $check_stmt->close();
                    }
                    $name_stmt->close();
                }
                echo json_encode(['success' => true]);
            } else {
                http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao atualizar item.']);
            }
            $stmt->close();
            break;

        case 'deleteGradeLoja':
            $stmt = $conn->prepare("DELETE FROM grade_loja WHERE id = ?");
            $stmt->bind_param("i", $input['id']);
            $stmt->execute();
            echo json_encode(['success' => true]);
            $stmt->close();
            break;

        case 'getPurchaseDemands':
            $result = $conn->query("SELECT * FROM purchase_demands ORDER BY status ASC, created_at DESC");
            echo json_encode(['success' => true, 'purchaseDemands' => $result->fetch_all(MYSQLI_ASSOC)]);
            break;

        case 'completePurchaseDemand':
            if (isset($_SESSION['role']) && ($_SESSION['role'] === 'manager' || $_SESSION['role'] === 'director')) {
                $stmt = $conn->prepare("UPDATE purchase_demands SET status='Concluído', completed_by=?, completed_at=NOW() WHERE id=?");
                $stmt->bind_param("si", $_SESSION['name'], $input['id']);
                if ($stmt->execute()) { echo json_encode(['success' => true]); }
                else { http_response_code(500); echo json_encode(['success' => false, 'message' => 'Erro ao concluir demanda.']); }
                $stmt->close();
            } else {
                http_response_code(403); echo json_encode(['success' => false, 'message' => 'Ação não permitida.']);
            }
            break;
    }

    $conn->close();
    exit;
}
?>