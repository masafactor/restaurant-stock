<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  order: Object,       // controllerで { ...po, isDraft, isSubmitted, ... }
  locations: Array,    // [{id,name}]
  can: Object,         // { submit, receive, close, update, delete }
})

const submitForm = useForm({})
const closeForm  = useForm({})

// ✅ 行ごとの受入数量を含めたフォーム（残数を初期値に提案）
const receiveForm = useForm({
  location_id: props.locations[0]?.id ?? null,
  moved_at: '',
  note: '',
  lines: props.order.lines.map(l => ({
    id: l.id,
    qty: Math.max(0, Number(l.qty) - Number(l.received_qty ?? 0)),
  })),
})



const submitOrder = () => {
  submitForm.post(
    route('purchase-orders.submit', { purchase_order: props.order.id })
  )
}

const receiveOrder = () => {
      if (!receiveForm.lines.some(x => Number(x.qty) > 0)) {
    alert('受入数量を入力してください。')
    return
  }
  receiveForm.post(
    route('purchase-orders.receive', { purchase_order: props.order.id })
  )
}

const closeOrder = () => {
  closeForm.post(
    route('purchase-orders.close', { purchase_order: props.order.id })
  )
}

</script>

<template>
  <AuthenticatedLayout>
    <Head :title="`発注 #${order.id}`" />

    <div class="max-w-6xl mx-auto p-6 space-y-6">
      <!-- ヘッダ -->
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">発注 #{{ order.id }}</h1>
        <div class="flex gap-3">
          <Link v-if="can?.update && order.isDraft"
                :href="route('purchase-orders.edit', order.id)"
                class="px-3 py-2 border rounded">
            編集
          </Link>
          <Link v-if="can?.delete && order.isDraft"
                method="delete"
                :href="route('purchase-orders.destroy', order.id)"
                class="px-3 py-2 border rounded text-red-600"
                onclick="return confirm('削除しますか？')">
            削除
          </Link>
        </div>
      </div>

      <!-- 概要 -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="rounded border bg-white p-4">
          <div class="text-gray-500 text-sm">仕入先</div>
          <div class="text-lg">{{ order.supplier?.name }}</div>
        </div>
        <div class="rounded border bg-white p-4">
          <div class="text-gray-500 text-sm">状態</div>
          <div class="text-lg font-mono">{{ order.status }}</div>
        </div>
        <div class="rounded border bg-white p-4">
          <div class="text-gray-500 text-sm">発注日</div>
          <div>{{ order.ordered_at ?? '-' }}</div>
        </div>
        <div class="rounded border bg-white p-4">
          <div class="text-gray-500 text-sm">納期</div>
          <div>{{ order.expected_at ?? '-' }}</div>
        </div>
      </div>

      <!-- 明細 -->
      <div class="rounded border bg-white">
        <table class="min-w-full">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 border">SKU</th>
              <th class="px-3 py-2 border">商品名</th>
              <th class="px-3 py-2 border text-right">数量</th>
              <th class="px-3 py-2 border text-right">受入済</th>
              <th class="px-3 py-2 border text-right">単価</th>
              <th class="px-3 py-2 border text-right">金額</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="ln in order.lines" :key="ln.id" class="hover:bg-gray-50">
              <td class="px-3 py-2 border font-mono">{{ ln.item?.sku }}</td>
              <td class="px-3 py-2 border">{{ ln.item?.name }}</td>
              <td class="px-3 py-2 border text-right">{{ ln.qty }}</td>
              <td class="px-3 py-2 border text-right">{{ ln.received_qty ?? 0 }}</td>
              <td class="px-3 py-2 border text-right">{{ ln.unit_cost ?? '-' }}</td>
              <td class="px-3 py-2 border text-right">
                ¥{{ (Number(ln.qty) * Number(ln.unit_cost ?? 0)).toLocaleString() }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- 状態遷移 -->
      <div class="flex flex-col gap-4">
        <button
          v-if="order.isDraft && can?.submit"
          class="bg-indigo-600 text-white px-4 py-2 rounded self-start"
          :disabled="submitForm.processing"
          @click="submitOrder">
          提出
        </button>

        <!-- 受入（部分受入対応） -->
        <div v-if="order.isSubmitted && can?.receive" class="rounded border p-4 bg-white space-y-3">
          <div class="font-semibold">受入処理</div>

          <div class="flex flex-wrap gap-3 items-end">
            <select v-model="receiveForm.location_id" class="border rounded px-3 py-2">
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
            </select>
            <input v-model="receiveForm.moved_at" type="date" class="border rounded px-3 py-2" />
            <input v-model="receiveForm.note" type="text" class="border rounded px-3 py-2 w-64" placeholder="備考(任意)" />
          </div>

          <div class="overflow-auto">
            <table class="min-w-full border">
              <thead class="bg-gray-100">
                <tr>
                  <th class="border px-2 py-1">SKU</th>
                  <th class="border px-2 py-1">商品名</th>
                  <th class="border px-2 py-1 text-right">発注数</th>
                  <th class="border px-2 py-1 text-right">受入済</th>
                  <th class="border px-2 py-1 text-right">残数</th>
                  <th class="border px-2 py-1 w-32 text-right">今回受入</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(l,i) in order.lines" :key="l.id">
                  <td class="border px-2 py-1 font-mono">{{ l.item?.sku }}</td>
                  <td class="border px-2 py-1">{{ l.item?.name }}</td>
                  <td class="border px-2 py-1 text-right">{{ l.qty }}</td>
                  <td class="border px-2 py-1 text-right">{{ l.received_qty ?? 0 }}</td>
                  <td class="border px-2 py-1 text-right">
                    {{ Math.max(0, Number(l.qty) - Number(l.received_qty ?? 0)) }}
                  </td>
                  <td class="border px-2 py-1 text-right">
                    <input v-model.number="receiveForm.lines[i].qty"
                           type="number" min="0" step="0.001"
                           class="border rounded px-2 py-1 w-28 text-right" />
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <button class="bg-green-600 text-white px-4 py-2 rounded"
                  :disabled="receiveForm.processing"
                  @click="receiveOrder">
            受入を登録
          </button>

          <div v-if="receiveForm.errors.lines" class="text-red-600 text-sm">
            {{ receiveForm.errors.lines }}
          </div>
        </div>

        <button
          v-if="order.isReceived && can?.close"
          class="bg-gray-800 text-white px-4 py-2 rounded self-start"
          :disabled="closeForm.processing"
          @click="closeOrder">
          クローズ
        </button>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
