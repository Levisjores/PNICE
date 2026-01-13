<template>
    <div class="container" align="center">
        <h1>Statistique Nationale de PNICE</h1>

        <hr class="hr-3">
        <h2>Graphique en baton</h2>
        <BarChartOne class="colored" />
    </div>
    <hr class="hr-3" />
    <div class="container" align="center">
        <h2>Graphique en Ligne</h2>
        <LineChartOne />
    </div>
</template>

<script setup>
import BarChartOne from '../../charts/BarChart/BarChartOne.vue';
import LineChartOne from '../../charts/LineChart/LineChartOne.vue'

</script>

<style scoped>

.container
{
    color: white;
}


</style>