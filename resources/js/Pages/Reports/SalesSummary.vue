<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  from: { type: String, default: '' },
  to: { type: String, default: '' },
  revenue: { type: Number, default: 0 },
  days: { type: Number, default: 0 },
  avg_per_day: { type: Number, default: 0 },
  total_qty: { type: Number, default: 0 },
})

const form = useForm({
  from: props.from ?? '',
  to: props.to ?? '',
})

const search = () => {
  form.get(route('reports.sales-summary'), { preserveState: true, replace: true })
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="売上サマリー" />

    <div class="max-w-6xl mx-auto p-6 space-y-6">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">売上サマリー</h1>
      </div>

      <!-- フィルター -->
      <form @submit.prevent="search" class="flex flex-wrap items-end gap-3">
        <div>
          <label class="block text-sm text-gray-600">From</label>
          <input v-model="form.from" type="date" class="border rounded px-3 py-2" />
        </div>
        <div>
          <label class="block text-sm text-gray-600">To</label>
          <input v-model="form.to" type="date" class="border rounded px-3 py-2" />
        </div>
        <button class="bg-gray-800 text-white px-4 py-2 rounded">表示</button>
      </form>

      <!-- KPI カード -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-lg border bg-white p-4">
          <div class="text-sm text-gray-500">売上合計</div>
          <div class="mt-1 text-2xl font-semibold">¥{{ (props.revenue ?? 0).toLocaleString() }}</div>
        </div>
        <div class="rounded-lg border bg-white p-4">
          <div class="text-sm text-gray-500">販売日数</div>
          <div class="mt-1 text-2xl font-semibold">{{ props.days ?? 0 }} 日</div>
        </div>
        <div class="rounded-lg border bg-white p-4">
          <div class="text-sm text-gray-500">平均売上/日</div>
          <div class="mt-1 text-2xl font-semibold">¥{{ (props.avg_per_day ?? 0).toLocaleString() }}</div>
        </div>
        <div class="rounded-lg border bg-white p-4">
          <div class="text-sm text-gray-500">販売数量合計</div>
          <div class="mt-1 text-2xl font-semibold">{{ (props.total_qty ?? 0).toLocaleString() }}</div>
        </div>
      </div>

      <!-- 期間表示 -->
      <div class="text-sm text-gray-600">
        期間：
        <span class="font-medium">{{ props.from || '—' }}</span>
        〜
        <span class="font-medium">{{ props.to || '—' }}</span>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
