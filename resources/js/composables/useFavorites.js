import { computed, effectScope, ref, watch } from "vue";
import { usePage } from "@inertiajs/vue3";

const ids = ref([]);
const count = ref(0);
let initialized = false;

const toIdArray = (value) => (value || []).map((id) => Number(id));

export function useFavorites() {
    const page = usePage();

    if (!initialized) {
        initialized = true;

        ids.value = toIdArray(page.props.$favorites);
        count.value = Number(page.props.$favoriteCount ?? 0);

        // Dùng effect scope tách rời để watcher không bị huỷ khi
        // component gọi nó bị unmount lúc Inertia chuyển trang.
        effectScope(true).run(() => {
            watch(
                () => page.props.$favorites,
                (value) => {
                    ids.value = toIdArray(value);
                }
            );
            watch(
                () => page.props.$favoriteCount,
                (value) => {
                    count.value = Number(value ?? 0);
                }
            );
        });
    }

    const favoriteIds = computed(() => ids.value);

    const isFavorited = (productId) => ids.value.includes(Number(productId));

    // Áp dụng kết quả trả về từ AJAX để cập nhật ngay, không cần chờ server props
    const applyToggle = (productId, favorited, newCount = null) => {
        const id = Number(productId);
        const index = ids.value.indexOf(id);
        if (favorited && index === -1) {
            ids.value.push(id);
        } else if (!favorited && index !== -1) {
            ids.value.splice(index, 1);
        }
        if (newCount !== null) count.value = Number(newCount);
    };

    return { favoriteIds, count, isFavorited, applyToggle };
}
