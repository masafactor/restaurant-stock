<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  from: String,
  to: String,
  data: Array,
})

const form = useForm({ from: props.from ?? '', to: props.to ?? '' })
const search = () => form.get(route('reports.purchase-vs-sales'), { preserveState: true, replace: true })
</script>

<template>
  <AuthenticatedLayout>
    <Head title="売上 vs 仕入（日別）" />
    <div class="max-w-5xl mx-auto p-6 space-y-4">
      <h1 class="text-2xl font-bold">売上 vs 仕入（日別）</h1>

      <form @submit.prevent="search" class="flex gap-3 items-end">
        <div>
          <label class="block text-sm text-gray-600">From</label>
          <input v-model="form.from" type="date" class="border rounded px-3 py-2" />
        </div>
        <div>
          <label class="block text-sm text-gray-600">To</label>
          <input v-model="form.to" type="date" class="border rounded px-3 py-2" />
        </div>
        <button class="bg-gray-800 text-white px-3 py-2 rounded">表示</button>
      </form>

      <table class="min-w-full border border-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-3 py-2 border">日付</th>
            <th class="px-3 py-2 border text-right">売上</th>
            <th class="px-3 py-2 border text-right">仕入</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="r in props.data" :key="r.date" class="hover:bg-gray-50">
            <td class="px-3 py-2 border whitespace-nowrap">{{ r.date }}</td>
            <td class="px-3 py-2 border text-right">¥{{ r.sales.toLocaleString() }}</td>
            <td class="px-3 py-2 border text-right">¥{{ r.purchases.toLocaleString() }}</td>
          </tr>
          <tr v-if="!props.data?.length">
            <td colspan="3" class="px-3 py-8 text-center text-gray-500">データがありません</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AuthenticatedLayout>
</template>
