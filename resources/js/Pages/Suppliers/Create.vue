<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const form = useForm({
  name: '',
  note: '',
})

const submit = () => {
  form.post(route('suppliers.store'))
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="仕入先 新規登録" />
    <div class="max-w-3xl mx-auto p-6 space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">仕入先 新規登録</h1>
        <Link :href="route('suppliers.index')" class="text-gray-600 hover:underline">一覧へ戻る</Link>
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">名前 <span class="text-red-500">*</span></label>
          <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" />
          <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">備考</label>
          <textarea v-model="form.note" class="w-full border rounded px-3 py-2" rows="4" />
          <div v-if="form.errors.note" class="text-red-600 text-sm mt-1">{{ form.errors.note }}</div>
        </div>

        <div class="flex gap-3">
          <button type="submit" :disabled="form.processing"
                  class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-60">
            登録する
          </button>
          <Link :href="route('suppliers.index')" class="px-4 py-2 rounded border">キャンセル</Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
