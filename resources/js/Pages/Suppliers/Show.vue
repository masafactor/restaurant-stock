<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  supplier: Object,
  can: Object,
})
</script>

<template>
  <AuthenticatedLayout>
    <Head :title="`仕入先 #${supplier.id}`" />
    <div class="max-w-4xl mx-auto p-6 space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">仕入先 #{{ supplier.id }}</h1>
        <div class="flex gap-3">
          <Link v-if="can?.update" :href="route('suppliers.edit', supplier.id)" class="px-3 py-2 border rounded">編集</Link>
          <Link v-if="can?.delete" as="button" method="delete"
                :href="route('suppliers.destroy', supplier.id)"
                class="px-3 py-2 border rounded text-red-600"
                onclick="return confirm('削除しますか？')">
            削除
          </Link>
          <Link :href="route('suppliers.index')" class="px-3 py-2 border rounded">一覧へ戻る</Link>
        </div>
      </div>

      <div class="rounded border bg-white p-4 space-y-2">
        <div>
          <div class="text-gray-500 text-sm">名前</div>
          <div class="text-lg">{{ supplier.name }}</div>
        </div>
        <div>
          <div class="text-gray-500 text-sm">備考</div>
          <div class="whitespace-pre-wrap">{{ supplier.note ?? '-' }}</div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
