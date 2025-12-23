<template>
  <div class="flex min-h-screen w-full flex-col bg-white">
    <div class="modal-header flex justify-center">
      <div
        class="flex w-80 items-center justify-between px-[10px] md:w-4/6 lg:w-1/2"
      >
        <img class="w-36 md:w-60" :src="'/images/theme-logo.png'" alt="logo" />

        <button
          class="rounded-full bg-primary px-2 py-2 text-xs text-white md:px-4 md:py-2 md:text-sm"
        >
          {{ $t('button.login') }}
        </button>
      </div>
    </div>

    <div class="md:flex md:justify-center">
      <div class="px-[10px] py-3 md:w-4/6 lg:w-1/2">
        <form class="flex flex-col items-center" @submit.prevent="enter">
          <div class="w-80 px-[10px] md:w-full">
            <div class="justify-left mb-4 flex w-full">
              <h3 class="modal-title text-base font-medium">Elige Opción</h3>
            </div>
            <!-- * Tarjetas -->
            <div class="mb-5">
              <div class="flex gap-8">
                <!-- * Menus -->
                <div
                  :class="{
                    'background border-b-2 border-b-primary text-heading':
                      option === $t('label.menus'),
                  }"
                  class="flex h-20 w-40 cursor-pointer flex-col items-center justify-center rounded-lg border-b-2 border-transparent bg-[#F7F7FC] shadow md:h-28 md:w-56 lg:h-40 lg:w-80"
                  @click="selected($t('label.menus'))"
                >
                  <i class="lab lab-reserve-line my-2" />
                  <span class="text-sm font-normal">Menus</span>
                </div>
                <!-- * Restaurantes -->
                <div
                  :class="{
                    'background border-b-2 border-b-primary text-heading':
                      option === $t('label.restaurants'),
                  }"
                  class="flex h-20 w-40 cursor-pointer flex-col items-center justify-center rounded-lg border-b-2 border-transparent bg-[#F7F7FC] shadow md:h-28 md:w-56 lg:h-40 lg:w-80"
                  @click="selected($t('label.restaurants'))"
                >
                  <i class="lab lab-dining-table my-2" />
                  <span class="text-sm font-normal">Restaurantes</span>
                </div>
              </div>
              <!-- Mensaje de error option -->
              <div class="mt-1 h-6 w-full">
                <span v-if="errorOption" class="text-red-500">
                  * Es obligatorio seleccionar una opción.
                </span>
              </div>
            </div>
          </div>
          <div class="w-80 px-[10px] md:w-full">
            <div class="form-col-12 mb-5 p-0">
              <div class="justify-left mb-4 flex w-full">
                <h3 class="modal-title text-base font-medium">Elige ciudad</h3>
              </div>
              <div
                class="header-search-group group flex h-10 w-full items-center justify-between gap-0 rounded-[0.375rem] border border-solid bg-[#F7F7FC] px-2 transition focus-within:border-primary focus-within:bg-white"
              >
                <button type="submit" class="header-search-submit ml-0 mr-1">
                  <v-icon
                    name="io-location-sharp"
                    class="h-[18px] w-[18px] text-[#EF4444]"
                  />
                </button>
                <input
                  type="search"
                  v-model="city"
                  placeholder=""
                  class="header-search-field h-full w-full font-normal text-paragraph placeholder-paragraph focus:outline-none"
                  ref="searchInput"
                />
              </div>
              <!-- Mensaje de error city -->
              <div class="mt-1 h-6 w-full">
                <span v-if="errorCity" class="text-red-500">
                  * Es obligatorio este campo.
                </span>
              </div>
            </div>
          </div>
          <!-- * Botones -->
          <div class="w-80 px-[10px] md:w-full">
            <div class="form-col-12 p-0">
              <div class="flex flex-wrap gap-3">
                <button type="submit" class="db-btn bg-primary py-2 text-white">
                  <i class="lab lab-save"></i>
                  <span>Entrar</span>
                </button>
                <button
                  v-if="!firstTime"
                  type="button"
                  class="modal-btn-outline modal-close"
                >
                  <i class="lab lab-close"></i>
                  <span>{{ $t('button.close') }}</span>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { mapState } from 'vuex'

export default {
  name: 'PageMain',
  data() {
    return {
      option: null,

      initialSelect: null,
      initialCity: '',

      errorOption: false,
      errorCity: false,

      firstTime: true,

      city: '',
    }
  },

  computed: {
    ...mapState({
      modalCity: (state) => state.userSelectCity.modalCity,
      selection: (state) => state.userOption.selection,
    }),
  },

  watch: {
    selection(newValue, oldValue) {
      if (newValue) {
        this.option = newValue
      }
    },

    modalCity(newValue, oldValue) {
      console.log(newValue)
      if (newValue) {
        this.infoModalShow()
        this.firstTime = false
      }
    },
  },

  methods: {
    selected: function (option) {
      this.option = option
    },

    enter: function () {
      if (this.option === 'Menús') {
        this.$router.push('/menus')
      } else if (this.option === 'Restaurantes') {
        this.$router.push('/restaurants')
      }

      if (this.option) {
        this.initialSelect = this.option
      }

      if (this.city) {
        this.initialCity = this.city
      }

      if (this.option && this.city) {
        this.errorOption = false
        this.errorCity = false
        // this.infoModalHide();
      } else {
        this.errorOption = !this.option
        this.errorCity = !this.city
        return
      }

      this.$store.dispatch('userSelectCity/save', this.city)

      this.$store.dispatch('userOption/save', this.option)

      this.$store.dispatch('userOption/saveSelection', this.option)
    },
  },
}
</script>

<style scoped>
.background {
  background-color: #dae8fd;
}
</style>
