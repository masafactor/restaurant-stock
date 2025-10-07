<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  as_of: String,
  total_valuation: Number,
  items: Array,
})

const form = useForm({ as_of: props.as_of ?? '' })
const search = () => form.get(route('reports.inventory-valuation'), { preserveState: true, replace: true })
</script>

<template>
  <AuthenticatedLayout>
    <Head title="在庫評価額" />
    <div class="max-w-6xl mx-auto p-6 space-y-4">
      <h1 class="text-2xl font-bold">在庫評価額</h1>

      <form @submit.prevent="search" class="flex gap-3 items-end">
        <div>
          <label class="block text-sm text-gray-600">基準日(As of)</label>
        <input v-model="form.as_of" type="date" class="border rounded px-3 py-2" />
        </div>
        <button class="bg-gray-800 text-white px-3 py-2 rounded">表示</button>
      </form>

      <div class="text-lg">
        合計評価額：<span class="font-bold">¥{{ (props.total_valuation ?? 0).toLocaleString() }}</span>
      </div>

      <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-3 py-2 border">SKU</th>
            <th class="px-3 py-2 border">商品名</th>
            <th class="px-3 py-2 border text-right">標準原価</th>
            <th class="px-3 py-2 border text-right">数量</th>
            <th class="px-3 py-2 border text-right">評価額</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="it in props.items" :key="it.id" class="hover:bg-gray-50">
            <td class="px-3 py-2 border font-mono">{{ it.sku }}</td>
            <td class="px-3 py-2 border">{{ it.name }}</td>
            <td class="px-3 py-2 border text-right">¥{{ it.standard_cost.toLocaleString() }}</td>
            <td class="px-3 py-2 border text-right">{{ it.qty }}</td>
            <td class="px-3 py-2 border text-right">¥{{ it.valuation.toLocaleString() }}</td>
          </tr>
          <tr v-if="!props.items?.length">
            <td colspan="5" class="px-3 py-8 text-center text-gray-500">データがありません</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AuthenticatedLayout>
</template>
