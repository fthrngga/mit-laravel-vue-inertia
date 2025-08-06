<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

// Test alert
const testAlert = () => {
  toast.success('Ini adalah test alert!');
};
</script>

<template>
  <Head title="Test Alert" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Test Alert
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <button @click="testAlert" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Test Alert
          </button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template> 