// firebase-messaging-sw.js
if( 'function' === typeof importScripts) {
    importScripts('https://www.gstatic.com/firebasejs/8.10.0/firebase-app.js');
    importScripts('https://www.gstatic.com/firebasejs/8.10.0/firebase-messaging.js');

    firebase.initializeApp({
        messagingSenderId: "270719948132",
        projectId: 'disdis-324711',
        apiKey: 'api-key',
        appId: 'app-id'
    });
    const messaging = firebase.messaging();

    if (messaging) {
        messaging.onBackgroundMessage(function (payload) {
            console.log('Handling background message', payload);

            const notificationTitle = payload.notification.title;
            const notificationOptions = {
                title : 'stakeon.io',
                body : 'Учавствуй в игре, получи призы!',
                icon: 'https://frontend.stakeon.io/photo/logo_medium.png',
                click_action : 'https://stakeon.io/'
            };

            self.registration.showNotification(notificationTitle,
                notificationOptions);
            // self.registration.showNotification(payload.data.title, payload.data);
        });

        self.addEventListener('notificationclick', function(event) {
            const target = event.notification.click_action || '/';
            event.notification.close();

            // This looks to see if the current is already open and focuses if it is
            event.waitUntil(clients.matchAll({
                type: 'window',
                includeUncontrolled: true
            }).then(function(clientList) {
                // clientList always is empty?!
                for (var i = 0; i < clientList.length; i++) {
                    var client = clientList[i];
                    if (client.url === target && 'focus' in client) {
                        return client.focus();
                    }
                }

                return clients.openWindow(target);
            }));
        });

    }
}
