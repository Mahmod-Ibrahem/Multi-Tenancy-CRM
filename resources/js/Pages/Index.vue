<template>
    <authenticated-layout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Tours Table
            </h2>
        </template>

        <TourTable />
    </authenticated-layout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/Admin/AuthenticatedLayout.vue";
import TourTable from "@/Pages/Admin/Tables/TourTable.vue";
</script>

<style scoped></style>
