import { createApp, h } from "vue";
import { createInertiaApp, usePage, router } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { ZiggyVue } from "../../vendor/tightenco/ziggy/dist/vue.m";
import Themes from "./themes";
import Swal from "sweetalert2";
import NProgress from "nprogress";
import axios from "axios";
import moment from "moment";
import "./loading.css";

const appName = window.document.getElementsByTagName("title")[0]?.innerText || "ThaiHQDevShop";

const { $token } = JSON.parse(document.getElementById("app").dataset.page).props;

axios.defaults.headers.common["Authorization"] = `Bearer ${$token}`;

const can = (abilities) => {
    const { $roles } = usePage().props;

    if (Array.isArray(abilities)) {
        return abilities.some((ability) => can(ability));
    }

    if (typeof abilities === "string") {
        return ($roles || []).includes(abilities);
    }

    return false;
};

const isAdmin = () => can(["admin"]) || can(["superuser"]);

window.can = can;
window.isAdmin = isAdmin;
window.__ = (text) => text;

window.__formatDateTime = (datetime) => moment(datetime).format("YYYY/MM/DD HH:mm");
window.__formatDate = (datetime) => moment(datetime).format("YYYY/MM/DD");
window.__formatTime = (datetime) => moment(datetime, "HH:mm:ss").format("HH:mm");
window.__formatMoney = (value) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(value || 0);

createInertiaApp({
    progress: false,
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob("./Pages/**/*.vue")),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .mixin({ methods: { can, isAdmin, __, themes: () => Themes } })
            .mount(el);
    },
});

window.Swal = Swal;
const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    showCloseButton: true,
    timer: 5000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
    },
});
window.Toast = Toast;

NProgress.configure({ showSpinner: false });

router.on("start", () => NProgress.start());
router.on("finish", () => NProgress.done());

router.on("finish", () => {
    const { $flash } = usePage().props;
    if (!$flash) return;

    const { success, error, info, warning } = $flash;

    const showToast = (message, icon) => {
        Toast.fire({ text: message, timer: 5000, icon });
    };

    if (success) showToast(success, "success");
    if (error) showToast(error, "error");
    if (info) showToast(info, "info");
    if (warning) showToast(warning, "warning");
});
