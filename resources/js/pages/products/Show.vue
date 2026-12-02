<script setup>
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from '@/components/ui/card';
import TextLink from '@/components/TextLink.vue';
import { dashboard } from '@/routes';
import { index as productsIndex, edit } from '@/routes/products';

const props = defineProps({
  product: {
    type: Object,
    required: true
  }
})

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
      title: props.product.name,
    },
  ],
});
</script>

<template>

  <Head title="Show Product" />

  <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
    <Card class="mx-auto rounded-xl w-175">
      <CardHeader class="ps-3 border-b flex justify-between items-center">
        <CardTitle class="text-xl">{{ product.name }}</CardTitle>
      </CardHeader>
      <CardContent class="p-3">
        <div class="grid grid-cols-2 gap-x-6">
          <dl>
            <dt class="mb-1"><strong>Name</strong></dt>
            <dd class="mb-3">{{ product.name }}</dd>
            <dt class="mb-1"><strong>Brand</strong></dt>
            <dd class="mb-3">{{ product.brand }}</dd>
            <dt class="mb-1"><strong>Category</strong></dt>
            <dd class="mb-3">{{ product.category.name }}</dd>
          </dl>
          <dl>
            <dt class="mb-1"><strong>Price</strong></dt>
            <dd class="mb-3">{{ product.price_formatted }}</dd>
            <dt class="mb-1"><strong>Weight</strong></dt>
            <dd class="mb-3">{{ product.weight }}</dd>
          </dl>
          <div class="col-span-2">
            <p class="mb-1"><strong>Description</strong></p>
            <p>{{ product.description }}</p>
          </div>
        </div>
        <hr class="my-4">
        <div class="space-x-2">
          <Link :href="edit(product)"
            class="px-3 py-2.5 text-sm font-medium text-center text-white bg-blue-500 rounded-md hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
            Edit</Link>
          <TextLink :href="productsIndex()">Cancel</TextLink>
        </div>
      </CardContent>
    </Card>
  </div>
</template>