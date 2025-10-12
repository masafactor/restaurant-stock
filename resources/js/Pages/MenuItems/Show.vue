<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  menu: Object, // controllerで load(['category','ingredients.item'])
  can: Object
})

const fmt = (n, d = 2) => (n ?? 0).toLocaleString(undefined, { minimumFractionDigits: d, maximumFractionDigits: d })
</script>

<template>
  <AuthenticatedLayout>
    <Head :title="`メニュー #${menu.id}`" />

    <div class="max-w-5xl mx-auto p-6 space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">メニュー #{{ menu.id }}</h1>
        <div class="flex gap-3">
          <Link v-if="can?.update" :href="route('menu-items.edit', menu.id)" class="px-3 py-2 border rounded">
            編集
          </Link>
          <Link v-if="can?.delete" as="button" method="delete"
                :href="route('menu-items.destroy', menu.id)"
                class="px-3 py-2 border rounded text-red-600"
                onclick="return confirm('削除しますか？')">
            削除
          </Link>
          <Link :href="route('menu-items.index')" class="px-3 py-2 border rounded">一覧へ戻る</Link>
          <Link v-if="can?.update"
                as="button"
                method="post"
                :href="route('menu-items.recalc-cost', menu.id)"
                class="px-3 py-2 border rounded">
            原価を再計算（保存）
        </Link>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded border p-4">
          <div class="text-gray-500 text-sm">メニュー名</div>
          <div class="text-lg">{{ menu.name }}</div>
        </div>
        <div class="bg-white rounded border p-4">
          <div class="text-gray-500 text-sm">カテゴリ</div>
          <div class="text-lg">{{ menu.category?.name ?? '-' }}</div>
        </div>
        <div class="bg-white rounded border p-4">
          <div class="text-gray-500 text-sm">価格</div>
          <div class="text-lg">¥{{ fmt(menu.price, 2) }}</div>
        </div>
        <div class="bg-white rounded border p-4">
          <div class="text-gray-500 text-sm">原価（計算済）</div>
          <div class="text-lg">¥{{ fmt(menu.cost, 2) }}</div>
        </div>
        <div class="bg-white rounded border p-4">
          <div class="text-gray-500 text-sm">状態</div>
          <div class="text-lg">{{ menu.is_active ? '有効' : '無効' }}</div>
        </div>
      </div>

      <div class="bg-white rounded border">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 border">SKU</th>
              <th class="px-3 py-2 border">材料名</th>
              <th class="px-3 py-2 border text-right">使用量</th>
              <th class="px-3 py-2 border text-right">歩留まり(%)</th>
              <th class="px-3 py-2 border text-right">標準原価</th>
              <th class="px-3 py-2 border text-right">行コスト</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="ing in menu.ingredients" :key="ing.id" class="hover:bg-gray-50">
              <td class="px-3 py-2 border font-mono">{{ ing.item?.sku }}</td>
              <td class="px-3 py-2 border">{{ ing.item?.name }}</td>
              <td class="px-3 py-2 border text-right">{{ fmt(ing.qty, 3) }}</td>
              <td class="px-3 py-2 border text-right">{{ ing.wastage_rate ?? '-' }}</td>
              <td class="px-3 py-2 border text-right">¥{{ fmt(ing.item?.standard_cost, 4) }}</td>
              <td class="px-3 py-2 border text-right">
                ¥{{ fmt((Number(ing.qty) || 0) * (Number(ing.item?.standard_cost) || 0), 2) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
