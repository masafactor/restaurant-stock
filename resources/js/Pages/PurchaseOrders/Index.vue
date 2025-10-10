<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  orders: Object,
  filters: Object,
  can: Object,
})

const form = useForm({
  keyword: props.filters?.keyword ?? '',
  status: props.filters?.status ?? '',
})

const search = () => {
  form.get(route('purchase-orders.index'), { preserveState: true, replace: true })
}

const statusOptions = [
  { value: '', label: 'すべて' },
  { value: 'draft', label: '下書き' },
  { value: 'submitted', label: '提出済' },
  { value: 'received', label: '受入済' },
  { value: 'closed', label: 'クローズ' },
]
</script>

<template>
  <AuthenticatedLayout>
    <Head title="発注一覧" />

    <div class="max-w-7xl mx-auto p-6 space-y-4">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">発注一覧</h1>
        <Link v-if="can?.create" :href="route('purchase-orders.create')" class="bg-blue-600 text-white px-4 py-2 rounded">
          新規作成
        </Link>
      </div>

      <form @submit.prevent="search" class="flex flex-wrap gap-3 items-end">
        <div>
          <label class="block text-sm text-gray-600">仕入先</label>
          <input v-model="form.keyword" type="text" class="border rounded px-3 py-2" placeholder="仕入先名を検索" />
        </div>
        <div>
          <label class="block text-sm text-gray-600">状態</label>
          <select v-model="form.status" class="border rounded px-3 py-2">
            <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
          </select>
        </div>
        <button class="bg-gray-800 text-white px-4 py-2 rounded">検索</button>
      </form>

      <table class="min-w-full border">
        <thead class="bg-gray-100">
          <tr>
            <th class="border px-3 py-2 w-20">ID</th>
            <th class="border px-3 py-2">仕入先</th>
            <th class="border px-3 py-2">発注日</th>
            <th class="border px-3 py-2 text-right">合計</th>
            <th class="border px-3 py-2">状態</th>
            <th class="border px-3 py-2 w-40">操作</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="o in orders.data" :key="o.id" class="hover:bg-gray-50">
            <td class="border px-3 py-2 font-mono">{{ o.id }}</td>
            <td class="border px-3 py-2">{{ o.supplier?.name }}</td>
            <td class="border px-3 py-2">{{ o.ordered_at ?? '-' }}</td>
            <td class="border px-3 py-2 text-right">¥{{ Number(o.total ?? 0).toLocaleString() }}</td>
            <td class="border px-3 py-2">
              <span class="rounded bg-gray-100 px-2 py-1 text-xs">{{ o.status }}</span>
            </td>
            <td class="border px-3 py-2">
              <Link :href="route('purchase-orders.show', o.id)" class="text-blue-600 hover:underline">詳細</Link>
              <Link :href="route('purchase-orders.edit', o.id)" class="ml-3 text-gray-700 hover:underline">編集</Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AuthenticatedLayout>
</template>
