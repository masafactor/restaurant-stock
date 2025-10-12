<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  categories: Array,
  items: Array
})

const form = useForm({
  name: '',
  category_id: null,
  price: '',
  is_active: true,
  ingredients: []
})

const addIngredient = () => {
  form.ingredients.push({ item_id: '', qty: '', wastage_rate: '' })
}

const removeIngredient = (i) => form.ingredients.splice(i, 1)

const submit = () => {
  form.post(route('menu-items.store'))
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="メニュー登録" />

    <div class="max-w-4xl mx-auto p-6 space-y-6">
      <h1 class="text-2xl font-bold">メニュー登録</h1>

      <div class="bg-white rounded border p-4 space-y-3">
        <div>
          <label class="block text-sm font-semibold">メニュー名</label>
          <input v-model="form.name" type="text" class="border rounded w-full px-2 py-1" />
          <div v-if="form.errors.name" class="text-red-600 text-sm">{{ form.errors.name }}</div>
        </div>

        <div>
          <label class="block text-sm font-semibold">カテゴリ</label>
          <select v-model="form.category_id" class="border rounded w-full px-2 py-1">
            <option :value="null">選択なし</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold">価格</label>
          <input v-model="form.price" type="number" step="0.01" class="border rounded w-full px-2 py-1" />
        </div>

        <div>
          <label class="flex items-center gap-2">
            <input type="checkbox" v-model="form.is_active" />
            <span>有効</span>
          </label>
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
              <th class="border px-2 py-1"></th>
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
                <input v-model="ing.qty" type="number" step="0.001" class="border rounded w-24 text-right" />
              </td>
              <td class="border px-2 py-1 text-right">
                <input v-model="ing.wastage_rate" type="number" step="0.1" class="border rounded w-24 text-right" />
              </td>
              <td class="border px-2 py-1 text-center">
                <button @click="removeIngredient(i)" class="text-red-600">削除</button>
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
          登録
        </button>
        <Link :href="route('menu-items.index')" class="px-4 py-2 border rounded">戻る</Link>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
