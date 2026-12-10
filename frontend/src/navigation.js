import { reactive } from 'vue';

export const navigation = reactive({
    path: window.location.pathname,
});

let navigationHandler = () => Promise.resolve();

export function setNavigationHandler(handler) {
    navigationHandler = handler;
}

export async function visit(path, replace = false) {
    if (replace) {
        window.history.replaceState({}, '', path);
    } else {
        window.history.pushState({}, '', path);
    }

    navigation.path = window.location.pathname;
    await navigationHandler();
}

window.addEventListener('popstate', () => {
    navigation.path = window.location.pathname;
    navigationHandler();
});
