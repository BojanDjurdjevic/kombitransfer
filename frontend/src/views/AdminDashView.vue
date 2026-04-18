<script setup>

import { useUserStore } from '@/stores/user';
import AdminNav from '@/components/AdminNav.vue';
import AdminLayout from '@/layouts/AdminLayout.vue'
import AdminContent from '@/components/admin/AdminContent.vue'
import { useAdminStore } from '@/stores/admin';
import { onBeforeMount } from 'vue';
    
const user = useUserStore()
const admin = useAdminStore()

onBeforeMount(() => {
    admin.actions.fetchCountries()
})




</script>

<template>
    <!--
      <AdminNav />  
    -->
    <AdminLayout>
        <AdminContent />
    </AdminLayout>
</template>
