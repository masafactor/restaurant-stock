<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  suppliers: Array,
  items: Array,
})

const form = useForm({
  supplier_id: props.suppliers[0]?.id ?? null,
  ordered_at: '',
  expected_at: '',
  note: '',
  lines: [
    { item_id: props.items[0]?.id ?? null, qty: 1, unit_cost: 0 },
  ],
})

const addLine = () => form.lines.push({ item_id: props.items[0]?.id ?? null, qty: 1, unit_cost: 0 })
const removeLine = (i) => form.lines.splice(i, 1)

const submit = () => form.post(route('purchase-orders.store'))
</script>

<template>
  <AuthenticatedLayout>
    <Head title="発注 新規作成" />

    <div class="max-w-5xl mx-auto p-6 space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">発注 新規作成</h1>
        <Link :href="route('purchase-orders.index')" class="text-gray-600 hover:underline">一覧へ戻る</Link>
      </div>

      <form @submit.prevent="submit" class="space-y-5">
        <div>
          <label class="block text-sm">仕入先</label>
          <select v-model="form.supplier_id" class="border rounded px-3 py-2">
            <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
          </select>
          <div v-if="form.errors.supplier_id" class="text-red-600 text-sm mt-1">{{ form.errors.supplier_id }}</div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm">発注日</label>
            <input v-model="form.ordered_at" type="date" class="border rounded px-3 py-2" />
          </div>
          <div>
            <label class="block text-sm">納期</label>
            <input v-model="form.expected_at" type="date" class="border rounded px-3 py-2" />
          </div>
        </div>

        <div>
          <label class="block text-sm mb-2">明細</label>
          <div v-for="(ln, i) in form.lines" :key="i" class="flex flex-wrap gap-2 items-center mb-2">
            <select v-model="ln.item_id" class="border rounded px-3 py-2 min-w-[260px]">
              <option v-for="it in items" :key="it.id" :value="it.id">{{ it.sku }} — {{ it.name }}</option>
            </select>
            <input v-model.number="ln.qty" type="number" min="0.001" step="0.001" class="border rounded px-3 py-2 w-32" placeholder="数量" />
            <input v-model.number="ln.unit_cost" type="number" min="0" step="0.01" class="border rounded px-3 py-2 w-36" placeholder="単価" />
            <button type="button" class="px-3 py-2 border rounded" @click="removeLine(i)">削除</button>
          </div>
          <button type="button" class="px-3 py-2 border rounded" @click="addLine">＋ 明細追加</button>
          <div v-if="form.errors.lines" class="text-red-600 text-sm mt-1">{{ form.errors.lines }}</div>
        </div>

        <div>
          <label class="block text-sm">備考</label>
          <textarea v-model="form.note" rows="3" class="border rounded px-3 py-2 w-full"></textarea>
        </div>

        <button :disabled="form.processing" class="bg-blue-600 text-white px-4 py-2 rounded">登録する</button>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
