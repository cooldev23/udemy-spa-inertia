<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from '@/components/ui/card';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import ConfirmDeleteDialog from '@/components/ConfirmDeleteDialog.vue';
import Button from '@/components/ui/button/Button.vue';
import { create as productsCreate, show, edit, destroy } from '@/routes/products';

const props = defineProps({
  products: {
    type: Array,
    required: true
  }
})

const productToDelete = ref(null);

const confirmDelete = () => {
  if (!productToDelete.value) return;

  router.visit(destroy(productToDelete.value.id), {
    preserveScroll: true,
    onStart: () => {
      isDeleting.value = true;
    },
    onSuccess: () => {
      productToDelete.value = null;
    },
    onFinish: () => {
      isDeleting.value = false;
    },
  });
};
</script>

<template>
  <Head title="Products" />

  <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
    <Card class="rounded-xl">
      <CardHeader class="ps-3 border-b flex justify-between items-center">
        <CardTitle class="text-xl">Manage Products</CardTitle>
        <CardDescription>
          <Link :href="productsCreate()"
            class="px-3 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-md hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
            Add New Product</Link>
        </CardDescription>
      </CardHeader>
      <CardContent class="p-3">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
            <tr class="bg-gray-200">
              <th scope="col" class="px-6 py-3">
                Product name
              </th>
              <th scope="col" class="px-6 py-3">
                Category
              </th>
              <th scope="col" class="px-6 py-3">
                Price
              </th>
              <th scope="col" class="px-6 py-3">
                Weight
              </th>
              <th scope="col" class="px-6 py-3">
                Action
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id" class="bg-white border-b hover:bg-gray-100">
              <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                {{ product.name }}
              </th>
              <td class="px-6 py-4">
                {{ product.category.name }}
              </td>
              <td class="px-6 py-4">
                {{ product.price_formatted }}
              </td>
              <td class="px-6 py-4">
                {{ product.weight }}
              </td>
              <td class="px-6 py-4 space-x-2">
                <DropdownMenu>
                  <DropdownMenuTrigger as-child>
                    <!-- Options -->
                    <Button variant="ghost" size="icon"
                      class="size-10 w-auto p-1 focus-within:ring-2 focus-within:ring-primary">
                      Options
                    </Button>
                  </DropdownMenuTrigger>
                  <DropdownMenuContent align="end" class="w-56">
                    <DropdownMenuItem as-child>
                      <Link :href="show(product)">Show</Link>
                    </DropdownMenuItem>
                    <DropdownMenuItem as-child>
                      <Link :href="edit(product)">Edit</Link>
                    </DropdownMenuItem>
                    <DropdownMenuItem
                      class="w-full cursor-pointer text-red-600 focus:text-red-600 focus:bg-red-50 dark:text-red-400 dark:focus:text-red-300 dark:focus:bg-red-950/60"
                      @select="productToDelete = product">
                      Delete
                    </DropdownMenuItem>
                  </DropdownMenuContent>
                </DropdownMenu>
              </td>
            </tr>
          </tbody>
        </table>
      </CardContent>
    </Card>
    <!-- confirmation modal -->
    <ConfirmDeleteDialog
        :item="productToDelete"
        :destroy-route="destroy"
        @close="productToDelete = null"
    />
  </div>
</template>