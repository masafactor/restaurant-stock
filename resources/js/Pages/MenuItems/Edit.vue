<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  menu: Object,        // { id, name, category_id, price, is_active, ingredients:[{id,item_id,qty,wastage_rate,item:{...}}] }
  categories: Array,   // [{id,name}]
  items: Array         // [{id,sku,name,standard_cost}]
})

const form = useForm({
  name: props.menu.name ?? '',
  category_id: props.menu.category_id ?? null,
  price: props.menu.price ?? '',
  is_active: props.menu.is_active ?? true,
  ingredients: (props.menu.ingredients ?? []).map(ing => ({
    id: ing.id,
    item_id: ing.item_id,
    qty: ing.qty,
    wastage_rate: ing.wastage_rate ?? ''
  }))
})

const addIngredient = () => {
  form.ingredients.push({ item_id: '', qty: '', wastage_rate: '' })
}
const removeIngredient = (i) => form.ingredients.splice(i, 1)

const submit = () => {
  form.put(route('menu-items.update', props.menu.id))
}
</script>

<template>
  <AuthenticatedLayout>
    <Head :title="`メニュー編集 #${menu.id}`" />

    <div class="max-w-4xl mx-auto p-6 space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">メニュー編集</h1>
        <div class="flex gap-3">
          <Link :href="route('menu-items.show', menu.id)" class="px-3 py-2 border rounded">詳細へ戻る</Link>
          <Link as="button" method="delete"
                :href="route('menu-items.destroy', menu.id)"
                class="px-3 py-2 border rounded text-red-600"
                onclick="return confirm('削除しますか？')">
            削除
          </Link>
        </div>
      </div>

      <div class="bg-white rounded border p-4 space-y-3">
        <div>
          <label class="block text-sm font-semibold">メニュー名 <span class="text-red-500">*</span></label>
          <input v-model="form.name" type="text" class="border rounded w-full px-2 py-1" />
          <div v-if="form.errors.name" class="text-red-600 text-sm">{{ form.errors.name }}</div>
        </div>

        <div>
          <label class="block text-sm font-semibold">カテゴリ</label>
          <select v-model="form.category_id" class="border rounded w-full px-2 py-1">
            <option :value="null">選択なし</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
          <div v-if="form.errors.category_id" class="text-red-600 text-sm">{{ form.errors.category_id }}</div>
        </div>

        <div>
          <label class="block text-sm font-semibold">価格</label>
          <input v-model="form.price" type="number" step="0.01" class="border rounded w-full px-2 py-1" />
          <div v-if="form.errors.price" class="text-red-600 text-sm">{{ form.errors.price }}</div>
        </div>

        <div>
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" v-model="form.is_active" />
            <span>有効</span>
          </label>
          <div v-if="form.errors.is_active" class="text-red-600 text-sm">{{ form.errors.is_active }}</div>
        </div>
      </div>

      <div class="bg-white rounded border p-4 space-y-3">
        <div class="flex justify-between items-center">
          <h2 class="text-lg font-semibold">レシピ（材料）</h2>
          <button type="button" class="bg-gray-200 px-3 py-1 rounded" @click="addIngredient">＋ 行追加</button>
        </div>

        <table class="min-w-full border text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="border px-2 py-1">材料</th>
              <th class="border px-2 py-1 text-right">使用量</th>
              <th class="border px-2 py-1 text-right">歩留まり(%)</th>
              <th class="border px-2 py-1 w-24"></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(ing, i) in form.ingredients" :key="i">
              <td class="border px-2 py-1">
                <select v-model="ing.item_id" class="border rounded w-full">
                  <option value="">選択</option>
                  <option v-for="it in items" :key="it.id" :value="it.id">
                    {{ it.name }} ({{ it.sku }})
                  </option>
                </select>
              </td>
              <td class="border px-2 py-1 text-right">
                <input v-model="ing.qty" type="number" step="0.001" min="0.001" class="border rounded w-28 text-right" />
              </td>
              <td class="border px-2 py-1 text-right">
                <input v-model="ing.wastage_rate" type="number" step="0.1" min="0" max="100" class="border rounded w-28 text-right" />
              </td>
              <td class="border px-2 py-1 text-center">
                <button class="text-red-600" @click="removeIngredient(i)">削除</button>
              </td>
            </tr>
          </tbody>
        </table>

        <div v-if="form.errors.ingredients" class="text-red-600 text-sm">
          {{ form.errors.ingredients }}
        </div>
      </div>

      <div class="flex gap-3">
        <button type="button"
                class="bg-indigo-600 text-white px-4 py-2 rounded"
                :disabled="form.processing"
                @click="submit">
          更新
        </button>
        <Link :href="route('menu-items.show', menu.id)" class="px-4 py-2 border rounded">キャンセル</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
