<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const form = useForm({
  sold_at: '',
  source: '',
  file: null,
})

const submit = () => {
  form.post(route('daily-sales.import'), { forceFormData: true })
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="売上CSVインポート" />
    <div class="max-w-2xl mx-auto p-6 space-y-6">
      <h1 class="text-2xl font-bold">売上CSVインポート</h1>

      <div class="bg-white border rounded p-4 space-y-4">
        <div>
          <label class="block text-sm text-gray-600 mb-1">日付</label>
          <input type="date" v-model="form.sold_at" class="border rounded w-full px-3 py-2" />
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">データソース（任意）</label>
          <input type="text" v-model="form.source" placeholder="POS名など" class="border rounded w-full px-3 py-2" />
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">CSVファイル</label>
          <input type="file" @change="e => form.file = e.target.files[0]" accept=".csv" />
          <p class="text-xs text-gray-500 mt-1">列構成: menu_item_id, qty_sold</p>
        </div>

        <button
          class="bg-indigo-600 text-white px-4 py-2 rounded"
          :disabled="form.processing || !form.file"
          @click="submit">
          インポート
        </button>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
