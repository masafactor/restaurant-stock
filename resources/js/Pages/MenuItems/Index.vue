<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  menuItems: Object,
  filters: Object,
  can: Object
})
</script>

<template>
  <AuthenticatedLayout>
    <Head title="メニュー一覧" />

    <div class="max-w-6xl mx-auto p-6 space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">メニュー一覧</h1>
        <Link v-if="can.create"
              :href="route('menu-items.create')"
              class="bg-indigo-600 text-white px-4 py-2 rounded">
          新規登録
        </Link>
      </div>

      <div class="overflow-auto border rounded">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 border">メニュー名</th>
              <th class="px-3 py-2 border">カテゴリ</th>
              <th class="px-3 py-2 border text-right">価格</th>
              <th class="px-3 py-2 border text-right">原価</th>
              <th class="px-3 py-2 border">状態</th>
              <th class="px-3 py-2 border"></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="m in menuItems.data" :key="m.id" class="hover:bg-gray-50">
              <td class="px-3 py-2 border">{{ m.name }}</td>
              <td class="px-3 py-2 border">{{ m.category?.name ?? '-' }}</td>
              <td class="px-3 py-2 border text-right">¥{{ m.price ?? '-' }}</td>
              <td class="px-3 py-2 border text-right">¥{{ m.cost ?? '-' }}</td>
              <td class="px-3 py-2 border">{{ m.is_active ? '有効' : '無効' }}</td>
              <td class="px-3 py-2 border text-center">
                <Link :href="route('menu-items.show', m.id)" class="text-indigo-600 hover:underline">詳細</Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
