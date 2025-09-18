// sw.js

// Este evento é acionado quando o Service Worker é instalado.
self.addEventListener('install', event => {
  console.log('Service Worker instalado com sucesso!');
  // Força o novo Service Worker a se tornar ativo imediatamente.
  self.skipWaiting(); 
});

// Este evento é acionado quando o Service Worker é ativado.
self.addEventListener('activate', event => {
  console.log('Service Worker ativado com sucesso!');
  // Garante que o Service Worker tome controle da página imediatamente.
  return self.clients.claim();
});

// Este é o evento mais importante: ele "ouve" as notificações push do servidor.
self.addEventListener('push', event => {
  // Extrai os dados da notificação enviados pelo servidor.
  const data = event.data.json();
  
  console.log('Nova notificação recebida:', data);
  
  const title = data.title || 'Sistema de Gerenciamento de Qualidade';
  const options = {
    body: data.body,
    icon: 'icons/icon-192x192.png', // Ícone que aparecerá na notificação
    badge: 'icons/icon-72x72.png'   // Ícone para a barra de status (Android)
  };

  // Exibe a notificação.
  event.waitUntil(self.registration.showNotification(title, options));
});