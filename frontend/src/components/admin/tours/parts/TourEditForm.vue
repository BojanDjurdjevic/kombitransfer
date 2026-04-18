<script setup>
import { useAdminStore } from '@/stores/admin'
import { computed } from 'vue'
import { VNumberInput } from 'vuetify/labs/VNumberInput'

const admin = useAdminStore()

const isDisabled = computed(() =>
  !admin.changeDeps || !admin.changeTime || !admin.changeDuration || !admin.changeTourSeats || !admin.changePrice
)

const tourDays = [
  {id: 0, day: "Nedelja"},
  {id: 1, day: "Ponedeljak"},
  {id: 2, day: "Utorak"},
  {id: 3, day: "Sreda"},
  {id: 4, day: "Četvrtak"},
  {id: 5, day: "Petak"},
  {id: 6, day: "Subota"}
]
</script>

<template>
  <div class="w-100 pa-6 d-flex flex-column justify-space-around">
    <!-- DAYS + TIME -->
    <div>
      <v-select
        v-model="admin.changeDeps"
        class="w-100 mt-5"
        prepend-icon="mdi-calendar-month-outline"
        clearable
        chips
        multiple
        label="Izmeni dane polaska"
        :items="tourDays"
        item-title="day"
        item-value="id"
        @click:clear="admin.changeDeps = null"
      />

      <v-text-field
        v-model="admin.changeTime"
        class="w-100 mt-5"
        prepend-icon="mdi-clock-time-three-outline"
        label="Vreme polaska"
        placeholder="hh:mm:ss"
        clearable
        hint="Format: 08:30:00"
        persistent-hint
        :rules="[admin.validateTime]"
      />
    </div>

    <!-- NUMBERS -->
    <div class="mt-6">
      <div class="w-100 d-flex flex-column align-center">
        <h5>Trajanje (sati)</h5>
        <v-number-input
          v-model="admin.changeDuration"
          class="w-75 mt-1"
          control-variant="split"
          :min="1"
          :max="33"
        />
      </div>

      <div class="w-100 d-flex flex-column align-center mt-4">
        <h5>Maksimum putnika</h5>
        <v-number-input
          v-model="admin.changeTourSeats"
          class="w-75 mt-1"
          control-variant="split"
          :min="1"
          :max="8"
        />
      </div>

      <div class="w-100 d-flex flex-column align-center mt-4">
        <h5>Cena (€)</h5>
        <v-number-input
          v-model="admin.changePrice"
          class="w-75 mt-1"
          control-variant="split"
          :min="30"
        />
      </div>
    </div>

    <!-- ACTIONS -->
    <div class="w-100 d-flex justify-space-around mt-6">
      <v-btn
        color="green-darken-4"
        variant="elevated"
        :disabled="isDisabled"
        @click="admin.actions.updateTour"
      >
        Potvrdi
      </v-btn>

      <v-btn
        color="red-darken-3"
        @click="admin.actions.clearTourEdit"
      >
        Poništi
      </v-btn>
    </div>
  </div>
</template>
