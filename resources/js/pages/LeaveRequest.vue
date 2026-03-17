<template>
    <AppLayout title="Leave Requests">
        <div class="flex min-h-screen bg-gray-50">
            <AppSidebar />

            <div class="flex-1 ml-64">
                <div class="p-8">
                    <div class="mb-8">
                        <h1 class="text-2xl font-bold text-gray-900">My Leave Requests</h1>
                        <p class="text-gray-600">Kelola pengajuan cuti Anda</p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 bg-blue-100 rounded-full">
                                    <FileText class="h-6 w-6 text-blue-600" />
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Total Requests</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ stats.total_requests }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 bg-yellow-100 rounded-full">
                                    <Clock class="h-6 w-6 text-yellow-600" />
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Pending</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ stats.pending_requests }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 bg-green-100 rounded-full">
                                    <CheckCircle class="h-6 w-6 text-green-600" />
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-600">Approved</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ stats.approved_requests }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Leave Balances -->
                    <div class="bg-white p-6 rounded-lg shadow mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Leave Balance</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div v-for="balance in leaveBalances" :key="balance.id" class="border rounded-lg p-4">
                                <h3 class="font-medium text-gray-900 capitalize">{{ balance.name }} Leave</h3>
                                <div class="flex justify-between mt-2">
                                    <span class="text-gray-600">Remaining:</span>
                                    <span class="font-semibold">{{ balance.remaining }} / {{ balance.total_quota }} days</span>
                                </div>
                                <div class="mt-2 bg-gray-200 rounded-full h-2">
                                    <div
                                        class="bg-blue-500 h-2 rounded-full"
                                        :style="{ width: ((balance.total_quota - balance.remaining) / balance.total_quota * 100) + '%' }"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- New Request Button -->
                    <div class="bg-white p-6 rounded-lg shadow mb-8">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900">Request New Leave</h2>
                            <button
                                @click="showAddModal = true"
                                class="flex items-center rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                type="button"
                            >
                                <Plus class="mr-2 h-4 w-4" />
                                New Request
                            </button>
                        </div>
                    </div>

                    <!-- Requests Table -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b">
                            <h2 class="text-lg font-semibold text-gray-900">My Leave Requests</h2>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reason</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="request in leaveRequests" :key="request.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-medium text-gray-900 capitalize">{{ request.leave_type }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ request.start_date }} - {{ request.end_date }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm text-gray-900">{{ request.total_days }} days</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm text-gray-900">{{ request.reason }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="{
                                                    'bg-yellow-100 text-yellow-800': request.status === 'pending',
                                                    'bg-green-100 text-green-800': request.status === 'approved',
                                                    'bg-red-100 text-red-800': request.status === 'rejected',
                                                    'bg-gray-100 text-gray-800': request.status === 'cancelled'
                                                }"
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full capitalize"
                                            >
                                                {{ request.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button
                                                v-if="request.status === 'pending'"
                                                @click="cancelRequest(request.id)"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                Cancel
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="leaveRequests.length === 0">
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            No leave requests found
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Leave Request Modal -->
        <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-6">
            <div class="w-full max-w-md bg-white rounded-lg shadow-lg">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Request New Leave</h3>
                </div>

                <form @submit.prevent="submitRequest" class="p-6">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Leave Type</label>
                        <select
                            v-model="form.leave_type_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                            <option value="">Select leave type</option>
                            <option v-for="type in leaveTypes" :key="type.id" :value="type.id" class="capitalize">
                                {{ type.name }}
                            </option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input
                            v-model="form.start_date"
                            type="date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        />
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                        <input
                            v-model="form.end_date"
                            type="date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        />
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                        <textarea
                            v-model="form.reason"
                            rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Please provide a reason for your leave request"
                            required
                        ></textarea>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button
                            type="button"
                            @click="showAddModal = false"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-600 disabled:opacity-50"
                        >
                            {{ submitting ? 'Submitting...' : 'Submit Request' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import AppSidebar from '@/components/AppSidebar.vue'
import { FileText, Clock, CheckCircle, Plus } from 'lucide-vue-next'

interface LeaveRequest {
    id: number
    leave_type: string
    start_date: string
    end_date: string
    total_days: number
    reason: string
    status: string
    created_at: string
}

interface LeaveType {
    id: number
    name: string
}

interface LeaveBalance {
    id: number
    name: string
    total_quota: number
    used: number
    remaining: number
}

interface Stats {
    total_requests: number
    pending_requests: number
    approved_requests: number
}

interface Props {
    leaveRequests: LeaveRequest[]
    leaveTypes: LeaveType[]
    leaveBalances: LeaveBalance[]
    stats: Stats
}

const props = defineProps<Props>()

const showAddModal = ref(false)
const submitting = ref(false)

const form = reactive({
    leave_type_id: '',
    start_date: '',
    end_date: '',
    reason: ''
})

const resetForm = () => {
    form.leave_type_id = ''
    form.start_date = ''
    form.end_date = ''
    form.reason = ''
}

const submitRequest = () => {
    submitting.value = true

    router.post('/leave-requests', form, {
        onSuccess: () => {
            showAddModal.value = false
            resetForm()
            submitting.value = false
        },
        onError: (errors) => {
            console.log('Error submitting request:', errors)
            submitting.value = false
        }
    })
}

const cancelRequest = (id: number) => {
    if (confirm('Are you sure you want to cancel this leave request?')) {
        router.post(`/leave-requests/${id}/cancel`, {}, {
            onSuccess: () => {
                // Request will be reloaded automatically by Inertia
            },
            onError: (errors) => {
                console.log('Error cancelling request:', errors)
            }
        })
    }
}
</script>