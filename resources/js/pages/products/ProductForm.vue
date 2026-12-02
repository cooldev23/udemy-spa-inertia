<script setup>
import { Head, useForm, setLayoutProps } from '@inertiajs/vue3';
import { update, store, index as productsIndex } from '@/routes/products';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import InputError from '@/components/InputError.vue';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import Button from '@/components/ui/button/Button.vue';
import TextLink from '@/components/TextLink.vue';
import { computed, ref } from 'vue';
import { destroy } from '@/routes/products';
import { dashboard } from '@/routes';
import ConfirmDeleteDialog from '@/components/ConfirmDeleteDialog.vue';



const props = defineProps({
  categories: {
    type: Array,
    required: true
  },
  product: {
    type: Object,
    default: {}
  }
})

const form = useForm({
  name: props.product?.name ?? '',
  brand: props.product?.brand ?? '',
  category_id: props.product?.category?.id ? String(props.product.category.id) : '',
  price: props.product?.price ?? null,
  weight: props.product?.weight ?? null,
  description: props.product?.description ?? ''
})

const productToDelete = ref(null);

const isEdit = computed(() => Boolean(props.product?.id))

setLayoutProps({
  breadcrumbs: [
    {
      title: 'Dashboard',
      href: dashboard(),
    },
    {
      title: 'Products',
      href: productsIndex(),
    },
    {
      title: isEdit.value ? 'Edit ' + props.product.name : 'Add Product',
    },
  ],
});

const submit = () => {
  const action = isEdit.value
    ? update(props.product.id)
    : store();

  form.submit(action, {
    preserveScroll: true,
    onSuccess: () => !isEdit.value && form.reset(),
  });
};
</script>

<template>

  <Head :title="isEdit ? 'Update Product' : 'Add New Product'" />

  <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
    <Card class="mx-auto rounded-xl w-175">
      <CardHeader class="ps-3 border-b flex justify-between items-center">
        <CardTitle class="text-xl">{{ isEdit ? 'Update' : 'Add' }} Product</CardTitle>
      </CardHeader>
      <CardContent>
        <form @submit.prevent="submit">
          <div class="space-y-6">
            <div class="grid grid-cols-6 gap-6">
              <div class="col-span-6 sm:col-span-6">
                <Label for="name" class="mb-2" :class="{ 'text-red-700': form.errors.name }">Product Name</Label>
                <Input id="name" v-model="form.name" type="text"
                  :class="{ 'bg-red-50 dark:bg-red-50 border-red-500 text-red-900': form.errors.name, 'bg-green-50 dark:bg-green-50 border-green-300 text-green-900': form.name }"
                  @input="form.clearErrors('name')" />
                <InputError :message="form.errors.name" />
              </div>
              <div class="col-span-6 sm:col-span-3">
                <Label for="brand" class="mb-2" :class="{ 'text-red-700': form.errors.brand }">Product Brand</Label>
                <Input id="brand" v-model="form.brand" type="text"
                  :class="{ 'bg-red-50 dark:bg-red-50 border-red-500 text-red-900': form.errors.brand, 'bg-green-50 dark:bg-green-50 border-green-300 text-green-900': form.brand }"
                  @input="form.clearErrors('brand')" />
                <InputError :message="form.errors.brand" />
              </div>
              <div class="col-span-6 sm:col-span-3">
                <Label for="category_id" class="mb-2" :class="{ 'text-red-700': form.errors.category_id }">Product
                  Category</Label>
                <Select v-model="form.category_id" @update:model-value="form.clearErrors('category_id')">
                  <SelectTrigger class="w-full"
                    :class="{ 'bg-red-50 dark:bg-red-50 border-red-500 text-red-900': form.errors.category_id, 'bg-green-50 dark:bg-green-50 border-green-300 text-green-900': form.category_id }">
                    <SelectValue placeholder="Select a category" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem v-for="category in props.categories" :key="category.id" :value="String(category.id)">
                      {{ category.name }}
                    </SelectItem>
                  </SelectContent>
                </Select>
                <InputError :message="form.errors.category_id" />
              </div>
              <div class="col-span-6 sm:col-span-3">
                <Label for="price" class="mb-2" :class="{ 'text-red-700': form.errors.price }">Product Price</Label>
                <Input id="price" v-model="form.price" type="number" min="0" step="0.01" placeholder="$0.00"
                  :class="{ 'bg-red-50 dark:bg-red-50 border-red-500 text-red-900': form.errors.price, 'bg-green-50 dark:bg-green-50 border-green-300 text-green-900': form.price }"
                  @input="form.clearErrors('price')" />
                <InputError :message="form.errors.price" />
              </div>
              <div class="col-span-6 sm:col-span-3">
                <Label for="weight" class="mb-2" :class="{ 'text-red-700': form.errors.weight }">Product Weight</Label>
                <Input id="weight" v-model="form.weight" type="number" min="0" step="0.01" max="100" placeholder="0.00"
                  :class="{ 'bg-red-50 dark:bg-red-50 border-red-500 text-red-900': form.errors.weight, 'bg-green-50 dark:bg-green-50 border-green-300 text-green-900': form.weight }"
                  @input="form.clearErrors('weight')" />
                <InputError :message="form.errors.weight" />
              </div>
              <div class="col-span-6">
                <Label for="description" class="mb-2" :class="{ 'text-red-700': form.errors.description }">Product
                  Description</Label>
                <Textarea v-model="form.description" id="description" rows="3"
                  :class="{ 'bg-red-50 dark:bg-red-50 border-red-500 text-red-900': form.errors.description, 'bg-green-50 dark:bg-green-50 border-green-300 text-green-900': form.description }"
                  @input="form.clearErrors('description')" />
                <InputError :message="form.errors.description" />
              </div>
            </div>
          </div>
          <hr class="my-3" />
          <div class="flex justify-between items-center">
            <div class="space-x-2">
              <Button type="submit"
                class="cursor-point text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                :disabled="form.processing">{{ isEdit ? 'Update' : 'Save' }}</Button>
              <TextLink :href="productsIndex()">Cancel</TextLink>
            </div>
            <Button v-if="isEdit" type="button" variant="destructive" @click.prevent="productToDelete = product">
              Delete
            </Button>
          </div>
        </form>
      </CardContent>
    </Card>
    <!-- confirmation modal -->
    <ConfirmDeleteDialog :item="productToDelete" :destroy-route="destroy" @close="productToDelete = null" />
  </div>
</template>