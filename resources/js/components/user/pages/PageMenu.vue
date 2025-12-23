<script>
import LoadingComponent from '../../table/components/LoadingComponent.vue'
import statusEnum from '../../../enums/modules/statusEnum'
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel'
import ItemComponent from '../../table/components/ItemComponent.vue'
import itemDesignEnum from '../../../enums/modules/itemDesignEnum'
import itemTypeEnum from '../../../enums/modules/itemTypeEnum'
import orderTypeEnum from '../../../enums/modules/orderTypeEnum'
import activityEnum from '../../../enums/modules/activityEnum'
import paymentStatusEnum from '../../../enums/modules/paymentStatusEnum'
import SelectComponent from '../../table/tableMenu/SelectComponent.vue'
import RestaurantComponent from '../../table/components/RestaurantComponent.vue'
import appService from '../../../services/appService'
import alertService from '../../../services/alertService'
import { mapState } from 'vuex'

export default {
  name: 'PageMenu',
  components: {
    ItemComponent,
    LoadingComponent,
    Carousel,
    Slide,
    Pagination,
    Navigation,
    SelectComponent,
    RestaurantComponent,
  },
  data() {
    return {
      searchItem: '',
      cartCategories: [
        {
          id: 0,
          name: 'Todos',
          slug: 'all-items',
          description: '',
          status: 5,
          thumb: 'https://i.imgur.com/Uebx3yc.jpeg',
          cover: 'https://i.imgur.com/Uebx3yc.jpeg',
        },
        {
          id: 11,
          name: 'Entrantes',
          slug: 'beverages',
          description: '',
          status: 5,
          thumb: 'https://i.imgur.com/ro11nfM.png',
          cover: 'https://i.imgur.com/ro11nfM.png',
        },
        {
          id: 10,
          name: 'Principales',
          slug: 'side-orders',
          description: '',
          status: 5,
          thumb: 'https://i.imgur.com/Uebx3yc.jpeg',
          cover: 'https://i.imgur.com/Uebx3yc.jpeg',
        },
        {
          id: 9,
          name: 'Postres',
          slug: 'zoop-soups',
          description: '',
          status: 5,
          thumb: 'https://i.imgur.com/rBo6eoy.png',
          cover: 'https://i.imgur.com/rBo6eoy.png',
        },
        {
          id: 8,
          name: 'Bebidas',
          slug: 'house-special-salads',
          description: '',
          status: 5,
          thumb: 'https://i.imgur.com/7exoltl.png',
          cover: 'https://i.imgur.com/7exoltl.png',
        },
        {
          id: 7,
          name: 'Menu',
          slug: 'seafood-entrees',
          description: '',
          status: 5,
          thumb: 'https://i.imgur.com/Uebx3yc.jpeg',
          cover: 'https://i.imgur.com/Uebx3yc.jpeg',
        },
      ],

      searchItemCart: '',

      select: this.$t('label.menus'),

      menuItems: [this.$t('label.menus'), this.$t('label.restaurants')],

      loading: {
        isActive: false,
      },
      category: {
        id: 0,
        name: this.$t('label.all') + ' ' + this.$t('label.items'),
      },
      categoryProps: {
        search: {
          paginate: 0,
          order_column: 'id',
          order_type: 'asc',
          status: statusEnum.ACTIVE,
        },
      },
      settings: {
        itemsToShow: 8,
        wrapAround: false,
        snapAlign: 'start',
      },
      filterSettings: {
        itemsToShow: 10,
        wrapAround: false,
        snapAlign: 'start',
      },
      breakpoints: {
        // 200px and up
        200: {
          itemsToShow: 1.1,
          wrapAround: false,
          snapAlign: 'start',
        },
        // 250px and up
        250: {
          itemsToShow: 1.5,
          wrapAround: false,
          snapAlign: 'start',
        },
        // 300px and up
        300: {
          itemsToShow: 2.3,
          wrapAround: false,
          snapAlign: 'start',
        },
        // 375px and up
        375: {
          itemsToShow: 2.5,
          wrapAround: false,
          snapAlign: 'start',
        },
        540: {
          itemsToShow: 3.5,
          wrapAround: false,
          snapAlign: 'start',
        },
        // 700px and up
        700: {
          itemsToShow: 4.5,
          wrapAround: false,
          snapAlign: 'start',
        },
        // 1024 and up
        1024: {
          snapAlign: 'start',
          itemsToShow: 7,
          wrapAround: false,
        },
        // 1180 and up
        1180: {
          snapAlign: 'start',
          itemsToShow: 8,
          wrapAround: false,
        },
      },
      itemProps: {
        search: {
          paginate: 0,
          order_column: 'id',
          order_type: 'asc',
          item_category_id: '',
          status: statusEnum.ACTIVE,
        },
        property: {
          design: itemDesignEnum.LIST,
          type: null,
        },
      },
      enums: {
        activityEnum: activityEnum,
        paymentStatusEnum: paymentStatusEnum,
        itemTypeEnum: itemTypeEnum,
        itemDesignEnum: itemDesignEnum,
        orderTypeEnumArray: {
          [orderTypeEnum.DELIVERY]: this.$t('label.delivery'),
          [orderTypeEnum.TAKEAWAY]: this.$t('label.takeaway'),
          [orderTypeEnum.DINING_TABLE]: this.$t('label.dining_table'),
        },
      },
    }
  },

  watch: {
    cart(newFilter, oldFilter) {
      // if (newFilter) {
      //     this.showButton = true;
      // } else {
      //     this.showButton = false;
      // }

      this.searchItemCart = newFilter

      // if (newFilter.length > 25) {
      //     this.searchItemCart = newFilter.substring(0, 25);
      // } else {
      //     this.searchItemCart = newFilter;
      // }
    },

    lists(newFilter, oldFilter) {
      this.select = newFilter
    },

    city(newCity) {
      this.searchItemCity = newCity
    },

    '$i18n.locale': function () {
      this.menuItems = [
        this.$t('label.menus'),
        this.$t('label.offers'),
        this.$t('label.restaurants'),
      ]
    },
  },

  computed: {
    ...mapState({
      lists: (state) => state.userOption.lists,
      cart: (state) => state.userRestaurantName.lists,
      city: (state) => state.userSelectCity.city,
    }),

    categories: function () {
      // return this.$store.getters['tableItemCategory/lists'];
      return [];
    },
    items: function () {
      return this.$store.getters['frontendItem/lists']
    },
    setting: function () {
      return this.$store.getters['frontendSetting/lists']
    },
    order: function () {
      return this.$store.getters['tableDiningOrder/show']
    },
    paymentMethod: function () {
      return this.$store.getters['tableCart/paymentMethod']
    },
  },
  mounted() {
    this.loading.isActive = true

    this.itemList()

    this.$store
      // .dispatch('tableItemCategory/lists', this.categoryProps.search)
      .then((res) => {
        this.loading.isActive = false
      })
      .catch((err) => {
        this.loading.isActive = false
      })

    if (Object.keys(this.$route.query).length > 0) {
      this.loading.isActive = true
      this.$store
        .dispatch('tableDiningOrder/show', this.$route.query.id)
        .then((res) => {
          const modalTarget = this.$refs.confirmOrder
          modalTarget?.classList?.add('active')
          document.body.style.overflowY = 'hidden'
          this.loading.isActive = false
        })
        .catch((err) => {
          this.loading.isActive = false
        })
    }
  },
  methods: {
    search: function () {
      if (typeof this.searchItem !== 'undefined' && this.searchItem !== '') {
        this.$router.push({
          name: 'table.search',
          query: { s: this.searchItem },
        })
        this.searchItem = ''
      }
    },
    searchReset: function () {
      this.searchItem = ''
    },

    closeDropdown() {
      // Accede al método 'toggleDropdown' del componente hijo a través de la referencia 'dropdown'
      if (this.$refs.dropdown) {
        this.$refs.dropdown.closeSelector()
      }
    },

    closeModal: function () {
      const modalTarget = this.$refs.confirmOrder
      modalTarget?.classList?.remove('active')
      document.body.style.overflowY = 'auto'
      this.loading.isActive = false
    },
    allCategory: function (category) {
      this.itemProps.search.item_category_id = ''
      this.category = {
        id: 0,
        name: category.name,
      }
      this.itemList()
    },
    setCategory: function (id, slug = null) {
      this.itemProps.search.item_category_id = id
      this.itemList()
      if (slug !== null) {
        // this.loading.isActive = true
        // this.$store
        //   .dispatch('tableItemCategory/show', {
        //     slug: slug,
        //   })
        //   .then((res) => {
        //     this.category = res.data.data
        //     this.loading.isActive = false
        //   })
        //   .catch((err) => {
        //     this.loading.isActive = false
        //   })
      }
    },
    itemList: function () {
      this.loading.isActive = true
      this.$store
        .dispatch('frontendItem/lists', this.itemProps.search)
        .then((res) => {
          this.loading.isActive = false
        })
        .catch((err) => {
          this.loading.isActive = false
        })
    },
    itemTypeSet: function (e) {
      this.itemProps.property.type = e
    },
    itemTypeReset: function () {
      this.itemProps.property.type = null
    },
  },
}
</script>

<template>
  <section
    class="mb-32 mt-8 min-h-screen lg:mb-16 lg:mt-4"
    @click="closeDropdown"
  >
    <div class="container">
      <LoadingComponent :props="loading" />

      <div class="swiper menu-swiper mb-7" v-if="categories.length > 1">
        <div v-if="!searchItemCart" class="swiper-wrapper">
          <Carousel :settings="settings" :breakpoints="breakpoints">
            <Slide
              class="swiper-slide"
              v-for="(category, index) in categories"
              :key="category"
              :class="
                category.id === itemProps.search.item_category_id ||
                (category.id === 0 && itemProps.search.item_category_id === '')
                  ? 'pos-group'
                  : ''
              "
            >
              <router-link
                v-if="index === 0"
                to="#"
                @click.prevent="allCategory(category)"
                class="swiper-slide flex w-32 flex-col items-center gap-4 overflow-hidden rounded-2xl border-b-2 border-transparent bg-[#F7F7FC] p-3 text-center transition hover:bg-primary-light"
              >
                <img
                  class="h-10 drop-shadow-category"
                  :src="category.thumb"
                  alt="category"
                />
                <h3
                  class="w-full overflow-hidden text-ellipsis whitespace-nowrap font-rubik text-xs font-medium leading-[16px]"
                >
                  {{ category.name }}
                </h3>
              </router-link>
              <router-link
                v-else
                to="#"
                @click.prevent="setCategory(category.id, category.slug)"
                class="swiper-slide flex w-32 flex-col items-center gap-4 overflow-hidden rounded-2xl border-b-2 border-transparent bg-[#F7F7FC] p-3 text-center transition hover:bg-primary-light"
              >
                <img
                  class="h-10 drop-shadow-category"
                  :src="category.thumb"
                  alt="category"
                />
                <h3
                  class="w-full overflow-hidden text-ellipsis whitespace-nowrap font-rubik text-xs font-medium leading-[16px]"
                >
                  {{ category.name }}
                </h3>
              </router-link>
            </Slide>
          </Carousel>
        </div>

        <div v-if="!!searchItemCart" class="swiper-wrapper">
          <Carousel :settings="settings" :breakpoints="breakpoints">
            <Slide
              class="swiper-slide"
              v-for="(cartCategory, index) in cartCategories"
              :key="cartCategory"
              :class="
                cartCategory.id === itemProps.search.item_category_id ||
                (cartCategory.id === 0 &&
                  itemProps.search.item_category_id === '')
                  ? 'pos-group'
                  : ''
              "
            >
              <router-link
                v-if="index === 0"
                to="#"
                @click.prevent="allCategory(cartCategory)"
                class="swiper-slide flex w-32 flex-col items-center gap-4 overflow-hidden rounded-2xl border-b-2 border-transparent bg-[#F7F7FC] p-3 text-center transition hover:bg-primary-light"
              >
                <img
                  class="h-10 drop-shadow-category"
                  :src="cartCategory.thumb"
                  alt="cartCategory"
                />
                <h3
                  class="w-full overflow-hidden text-ellipsis whitespace-nowrap font-rubik text-xs font-medium leading-[16px]"
                >
                  {{ cartCategory.name }}
                </h3>
              </router-link>
              <router-link
                v-else
                to="#"
                @click.prevent="setCategory(cartCategory.id, cartCategory.slug)"
                class="swiper-slide flex w-32 flex-col items-center gap-4 overflow-hidden rounded-2xl border-b-2 border-transparent bg-[#F7F7FC] p-3 text-center transition hover:bg-primary-light"
              >
                <img
                  class="h-10 drop-shadow-category"
                  :src="cartCategory.thumb"
                  alt="category"
                />
                <h3
                  class="w-full overflow-hidden text-ellipsis whitespace-nowrap font-rubik text-xs font-medium leading-[16px]"
                >
                  {{ cartCategory.name }}
                </h3>
              </router-link>
            </Slide>
          </Carousel>
        </div>
      </div>

      <!-- * Filtros -->
      <div class="block" v-if="categories.length > 0">
        <form class="mb-5 p-2" @submit.prevent="search">
          <div class="row justify-around">
            <!-- * Buscador -->
            <div
              class="col-7 md:col-6 p-left px-1"
              :class="{
                'col-12 md:col-12 p-right':
                  select === $t('label.restaurants') && !searchItemCart,
              }"
            >
              <form
                @submit.prevent="search"
                class="db-field-control header-search-group group flex h-10 w-full items-center justify-between gap-0 rounded-[0.375rem] border border-solid bg-[#F7F7FC] px-3 placeholder-paragraph transition focus-within:bg-white"
              >
                <!-- * Icono de Buscador -->
                <div class="flex items-center gap-2">
                  <button
                    type="submit"
                    class="header-search-submit ml-[-2px] mr-1"
                  >
                    <v-icon name="oi-search" class="h-[18px] w-[17px]" />
                  </button>
                </div>

                <input
                  type="search"
                  v-model="searchItem"
                  placeholder="Buscar"
                  class="header-search-field h-full w-full font-normal text-heading placeholder-paragraph focus:outline-none"
                  ref="searchInput"
                />
              </form>
            </div>

            <!-- * Precio -->
            <SelectComponent
              v-if="select !== $t('label.restaurants') || !!searchItemCart"
              ref="dropdown"
              :title="$t('label.price')"
            />
          </div>
        </form>
      </div>

      <ItemComponent
        v-if="select !== $t('label.restaurants') || !!searchItemCart"
        :isFavorite="false"
        :items="items"
        :type="itemProps.property.type"
        :design="itemProps.property.design"
      />
    </div>
  </section>
</template>

<style scoped>
@media (min-width: 600px) {
  .p-left {
    padding-left: 4px;
  }

  .p-right {
    padding-right: 4px;
  }
}
</style>
