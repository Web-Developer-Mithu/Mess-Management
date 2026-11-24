import "./bootstrap";

if ("serviceWorker" in navigator) {
    window.addEventListener("load", () => {
        navigator.serviceWorker
            .register("/sw.js")
            .then((registration) => {
                registration.update();
            })
            .catch(() => {
                // The app remains fully usable when service workers are unavailable.
            });
    });
}
