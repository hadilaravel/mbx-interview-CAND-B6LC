<template>
    <div class="p-8 bg-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Order Management Dashboard</h1>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">total price</th>
                        <th class="p-4">status</th>
                        <th class="p-4">created at</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="order in orders.data" :key="order.id" class="border-b hover:bg-gray-50">
                        <td class="p-4">{{ order.id }}</td>
                        <td class="p-4 font-semibold">{{ order.user?.name || 'Unknown' }}</td>
                        <td class="p-4 text-green-600">${{ order.total_price }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Completed</span>
                        </td>
                        <td class="p-4 text-gray-500">{{ new Date(order.created_at).toLocaleString() }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-center items-center gap-2">
                <template v-for="(link, index) in orders.links" :key="index">
                    <a
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        class="px-4 py-2 border rounded transition-colors"
                        :class="link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
                    ></a>
                    <span v-else v-html="link.label" class="px-4 py-2 text-gray-400 border rounded cursor-not-allowed"></span>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>

defineProps({
    orders: Object
})
</script>
