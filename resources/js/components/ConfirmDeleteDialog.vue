<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

const props = defineProps({
    item: {
        type: Object,
        default: null,
    },
    destroyRoute: {
        type: Function,
        required: true,
    },
    title: {
        type: String,
        default: '',
    },
    description: {
        type: String,
        default: 'This action cannot be undone. This will permanently delete this item from the database.',
    },
});

const emit = defineEmits(['close']);

const isDeleting = ref(false);

const confirmDelete = () => {
    if (!props.item) return;

    router.visit(props.destroyRoute(props.item.id), {
        preserveScroll: true,
        onStart: () => {
            isDeleting.value = true;
        },
        onSuccess: () => {
            emit('close');
        },
        onFinish: () => {
            isDeleting.value = false;
        },
    });
};
</script>

<template>
    <Dialog
        :open="props.item !== null"
        @update:open="(open) => { if (!open && !isDeleting) emit('close') }"
    >
        <DialogContent>
            <DialogHeader>
                <DialogTitle>
                    {{ props.title || `Delete ${props.item?.name ?? 'item'}?` }}
                </DialogTitle>
                <DialogDescription>
                    {{ props.description }}
                </DialogDescription>
            </DialogHeader>

            <DialogFooter class="gap-2">
                <DialogClose as-child>
                    <Button variant="secondary" :disabled="isDeleting">
                        Cancel
                    </Button>
                </DialogClose>

                <Button
                    variant="destructive"
                    :disabled="isDeleting"
                    @click="confirmDelete"
                >
                    {{ isDeleting ? 'Deleting...' : 'Delete' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
