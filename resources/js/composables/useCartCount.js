import { effectScope, ref, watch } from "vue";
import { usePage } from "@inertiajs/vue3";

const count = ref(0);
let initialized = false;

export function useCartCount() {
    const page = usePage();

    if (!initialized) {
        initialized = true;

        count.value = Number(page.props.$cartCount ?? 0);

        // Dùng effect scope tách rời để watcher không bị huỷ khi
        // component gọi nó bị unmount lúc Inertia chuyển trang.
        effectScope(true).run(() => {
            watch(
                () => page.props.$cartCount,
                (value) => {
                    count.value = Number(value ?? 0);
                }
            );
        });
    }

    // Cập nhật ngay từ response AJAX mà không cần chờ server props
    const setCount = (value) => {
        count.value = Number(value ?? 0);
    };

    return { count, setCount };
}
