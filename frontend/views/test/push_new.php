<?php
/* @var $this yii\web\View */
?>
<h1>test/index</h1>

<p>
    You may change the content of this page by modifying
    the file <code><?= __FILE__; ?></code>.
</p>

<h1>Push notification center</h1>

<button type="button" onclick="subscribe()" id="subscribe_push">Следить за изменениями</button>

<!--<script type="text/javascript" src="//www.gstatic.com/firebasejs/3.6.8/firebase.js"></script>-->

<script type="text/javascript" src="https://www.gstatic.com/firebasejs/8.10.0/firebase-app.js"></script>
<script type="text/javascript" src="https://www.gstatic.com/firebasejs/8.10.0/firebase-messaging.js"></script>

<!--TODO скрипт для кросдоменного запроса-->
<script>
    // Create the XHR object.
    function createCORSRequest(method, url) {
        var xhr = new XMLHttpRequest();
        if ("withCredentials" in xhr) {
            // XHR for Chrome/Firefox/Opera/Safari.
            xhr.open(method, url, true);
        } else if (typeof XDomainRequest != "undefined") {
            // XDomainRequest for IE.
            xhr = new XDomainRequest();
            xhr.open(method, url);
        } else {
            // CORS not supported.
            xhr = null;
        }
        return xhr;
    }

    // Helper method to parse the title tag from the response.
    function getTitle(text) {
        return text.match('<title>(.*)?</title>');
    }

    // Make the actual CORS request.
    function makeCorsRequest() {
        // This is a sample server that supports CORS.
        var url = 'https://stakeon.io/test/test';

        var xhr = createCORSRequest('GET', url);
        if (!xhr) {
            alert('CORS not supported');
            return;
        }

        // Response handlers.
        xhr.onload = function() {
            var text = xhr.responseText;
            var title = getTitle(text);
            alert('Response from CORS request to ' + url + ': ' + title);
        };

        xhr.onerror = function() {
            alert('Woops, there was an error making the request.');
        };

        xhr.send();
    }
    makeCorsRequest();
</script>

<script>

    var name_token = 'firebaseMessagingToken';
    const firebaseConfig = {
        apiKey: "AIzaSyCchW0dCF1b6p9LHGq0ECUfQhYj-VogR9Y",
        authDomain: "disdis-324711.firebaseapp.com",
        projectId: "disdis-324711",
        storageBucket: "disdis-324711.appspot.com",
        messagingSenderId: "270719948132",
        appId: "1:270719948132:web:a3bcb7f3f08c4204855671",
        measurementId: "G-5B5ET53D9Y"
    };
    firebase.initializeApp(firebaseConfig)

    console.log(firebaseConfig);

    // браузер поддерживает уведомления
    // вообще, эту проверку должна делать библиотека Firebase, но она этого не делает
    if ('Notification' in window && location.protocol !== 'http:') {
        var messaging = firebase.messaging();

        messaging.onMessage(function(payload) {
            console.log('Message received. ', payload);
            // new Notification(payload.notification.title, payload.notification);

            // register fake ServiceWorker for show notification on mobile devices
            navigator.serviceWorker.register('firebase-messaging-sw.js');
            Notification.requestPermission(function(permission) {

                if (permission === 'granted') {
                    navigator.serviceWorker.ready.then(function(registration) {
                        console.log(payload.notification)
                        registration.showNotification(payload.notification.title, payload.notification.body);

                    }).catch(function(error) {
                        console.log('ServiceWorker registration failed', error);
                    });
                }
            });
        });

        if (Notification.permission === 'granted') {
            subscribe();
        }
    }

    function subscribe() {
        messaging.requestPermission()
            .then(function () {
                // получаем ID устройства
                messaging.getToken()
                    .then(function (currentToken) {

                        console.log(currentToken);

                        if (currentToken) {
                            sendTokenToServer(currentToken);
                        } else {
                            setTokenSentToServer(false);
                        }
                    })
                    .catch(function (err) {
                        console.warn('При получении токена произошла ошибка.', err);
                        setTokenSentToServer(false);
                    });
            })
            .catch(function (err) {
                console.warn('Не удалось получить разрешение на показ уведомлений.', err);
            });
    }

    // отправка ID на сервер
    function sendTokenToServer(currentToken) {
        if (!isTokenSentToServer(currentToken)) {

            setTokenSentToServer(currentToken);
        } else {
            // console.log('Токен уже отправлен на сервер.');
        }
    }

    function isTokenSentToServer(currentToken) {
        return window.localStorage.getItem(name_token) == currentToken && getCookie(name_token) == currentToken ;
    }

    function setTokenSentToServer(currentToken) {
        window.localStorage.setItem(
            name_token,
            currentToken ? currentToken : ''
        );
        setCookie(name_token, currentToken);
    }

    function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for(var i=0;i < ca.length;i++) {
            var c = ca[i];
            while (c.charAt(0)==' ') c = c.substring(1,c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
        }
        return null;
    }

    function setCookie(name,value) {
        var expires = "";
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }
</script>
