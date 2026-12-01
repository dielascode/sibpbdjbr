export function redirectBrowserBackHome(homeUrl) {
    if (!homeUrl) {
        return;
    }

    const normalizePath = (path) => path.replace(/\/+$/, '') || '/';
    const homePath = normalizePath(new URL(homeUrl, window.location.href).pathname);
    const currentPath = normalizePath(window.location.pathname);

    if (currentPath === homePath) {
        return;
    }

    const previousUrl = document.referrer;
    if (previousUrl) {
        const previous = new URL(previousUrl);
        const previousPath = normalizePath(previous.pathname);

        if (previous.origin === window.location.origin && previousPath === homePath) {
            return;
        }
    }

    window.history.pushState({ browserBackHome: true }, '', window.location.href);
    window.addEventListener('popstate', (event) => {
        if (event.state && event.state.browserBackHome) {
            return;
        }

        window.location.replace(homeUrl);
    }, { once: true });
}
