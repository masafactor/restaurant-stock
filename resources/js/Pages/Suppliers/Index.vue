<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  suppliers: Object,
  filters: Object,
  can: Object,
})

const form = useForm({
  keyword: props.filters?.keyword ?? ''
})

const search = () => {
  form.get(route('suppliers.index'), { preserveState: true, replace: true })
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="仕入先一覧" />

    <div class="max-w-7xl mx-auto p-6 space-y-4">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">仕入先一覧</h1>
        <Link v-if="can.create"
              :href="route('suppliers.create')"
              class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
          新規登録
        </Link>
      </div>

      <form @submit.prevent="search" class="flex gap-2">
        <input v-model="form.keyword" type="text" placeholder="名前・備考で検索" class="border rounded px-3 py-2" />
        <button class="bg-gray-800 text-white px-3 py-2 rounded">検索</button>
      </form>

      <div class="rounded border bg-white">
        <table class="min-w-full">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 border w-20">ID</th>
              <th class="px-3 py-2 border">名前</th>
              <th class="px-3 py-2 border">備考</th>
              <th class="px-3 py-2 border w-48">操作</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="s in suppliers.data" :key="s.id" class="hover:bg-gray-50">
              <td class="px-3 py-2 border font-mono">{{ s.id }}</td>
              <td class="px-3 py-2 border">
                <Link :href="route('suppliers.show', s.id)" class="text-blue-600 hover:underline">
                  {{ s.name }}
                </Link>
              </td>
              <td class="px-3 py-2 border">{{ s.note ?? '-' }}</td>
              <td class="px-3 py-2 border">
                <Link :href="route('suppliers.show', s.id)" class="text-gray-700 hover:underline">詳細</Link>
                <Link :href="route('suppliers.edit', s.id)" class="ml-3 text-blue-600 hover:underline">編集</Link>
                <Link as="button" method="delete"
                      :href="route('suppliers.destroy', s.id)"
                      class="ml-3 text-red-600 hover:underline"
                      onclick="return confirm('削除しますか？')">
                  削除
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- ページネーション（お好みで） -->
      <div class="flex items-center gap-2 text-sm text-gray-600">
        <span>全 {{ suppliers.total }} 件</span>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
