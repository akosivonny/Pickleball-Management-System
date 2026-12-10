import { computed, defineComponent, h, reactive, useAttrs, watch } from 'vue';
import { api, clearToken, saveToken } from './api.js';
import { visit } from './navigation.js';

export const page = reactive({
    props: {
        auth: { user: null },
        flash: {},
    },
});

export function setPageProps(props) {
    page.props = {
        ...props,
        auth: { user: props.auth?.user ?? null },
        flash: props.flash ?? {},
    };
}

export const Head = defineComponent({
    name: 'PageHead',
    props: {
        title: { type: String, default: '' },
    },
    setup(props) {
        watch(
            () => props.title,
            (title) => {
                if (title) document.title = `${title} | Pickleball Club`;
            },
            { immediate: true },
        );

        return () => null;
    },
});

export const Link = defineComponent({
    name: 'AppLink',
    inheritAttrs: false,
    props: {
        href: { type: String, required: true },
        method: { type: String, default: 'get' },
        as: { type: String, default: 'a' },
    },
    setup(props, { slots }) {
        const attrs = useAttrs();

        return () => h(props.as, {
            ...attrs,
            href: props.as === 'a' ? props.href : undefined,
            type: props.as === 'button' ? 'button' : undefined,
            onClick: async (event) => {
                if (props.method.toLowerCase() !== 'get' || props.as === 'button') {
                    event.preventDefault();
                    await performAction(props.method, props.href);
                } else if (event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
                    event.preventDefault();
                    await visit(props.href);
                }
            },
        }, slots.default?.());
    },
});

export function usePage() {
    return page;
}

export function useForm(initialValues) {
    const form = reactive({
        ...initialValues,
        processing: false,
        errors: {},
    });

    const submit = async (method, path) => {
        form.processing = true;
        form.errors = {};

        try {
            const { data } = await sendRequest(method, path, form);

            if (path === '/login' || path === '/register') {
                saveToken(data.token);
                page.props.auth.user = data.user;
                page.props.flash = {};
                await visit(data.user.is_admin ? '/admindashboard' : '/customerdashboard', true);
                return;
            }

            const destination = path === '/bookings'
                ? '/my-bookings'
                : path.startsWith('/courts')
                    ? '/courts'
                    : window.location.pathname;

            await visit(destination, true);
            page.props.flash = { success: data.message };
        } catch (error) {
            form.errors = error.response?.data?.errors
                ? Object.fromEntries(Object.entries(error.response.data.errors).map(([field, messages]) => [field, messages[0]]))
                : { form: error.response?.data?.message || error.message || 'The request could not be completed.' };

            if (form.errors.form) {
                page.props.flash = { error: form.errors.form };
            }
            await redirectIfUnauthorized(error);
        } finally {
            form.processing = false;
        }
    };

    form.post = (path) => submit('post', path);
    form.put = (path) => submit('put', path);
    form.patch = (path) => submit('patch', path);
    return form;
}

async function sendRequest(method, path, form) {
    if (path === '/logout') {
        await api.post('/logout');
        clearToken();
        page.props.auth.user = null;
        await visit('/login', true);
        return { data: {} };
    }

    const apiPath = path.startsWith('/admin/')
        ? `/admin${path}`
        : path.startsWith('/customer/')
            ? `/customer${path.slice('/customer'.length)}`
            : path === '/courts' || path.startsWith('/courts/')
                ? `/admin${path}`
                : path === '/bookings'
                    ? '/customer/bookings'
                    : path.startsWith('/bookings/')
                        ? `/admin${path}`
                    : path;

    const response = await api.request({
        method: method.toLowerCase(),
        url: apiPath,
        data: form ? Object.fromEntries(Object.entries(form).filter(([key, value]) => (
            !['processing', 'errors', 'post', 'put', 'patch'].includes(key) && typeof value !== 'function'
        ))) : undefined,
    });

    if (method.toLowerCase() !== 'get') {
        if (path !== '/login' && path !== '/register') {
            page.props.flash = {
                success: response.data.message,
                error: undefined,
            };
        }

        if (path.includes('/approve') || path.includes('/reject') || method.toLowerCase() === 'delete') {
            await visit(window.location.pathname, true);
        }
    }

    return response;
}

export const router = {
    patch: (path, data) => performAction('patch', path, data),
    delete: (path) => performAction('delete', path),
};

export const successMessage = computed(() => page.props.flash?.success);

async function performAction(method, path, data) {
    try {
        return await sendRequest(method, path, data);
    } catch (error) {
        await redirectIfUnauthorized(error);
        page.props.flash = {
            error: error.response?.data?.message || error.message || 'The request could not be completed.',
        };
        return null;
    }
}

async function redirectIfUnauthorized(error) {
    if (error.response?.status === 401) {
        clearToken();
        page.props.auth.user = null;
        await visit('/login', true);
    }
}
