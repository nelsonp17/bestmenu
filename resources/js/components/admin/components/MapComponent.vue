<!-- eslint-disable vue/block-lang -->
<script setup>
import { ref, reactive, onMounted } from "vue";
import LoadingContentComponent from "./LoadingContentComponent.vue";
import _ from "lodash";
import ENV from "../../../config/env";

const options = { libraries: ["places", "geometry", "drawing"] };
const loader = new Loader(ENV.GOOGLE_MAP_KEY, options);

const props = defineProps({
  location: Object,
  position: Function,
  setting: {
    type: Object,
    default: () => ({
      autocomplete: true,
      mouseEvent: true,
      currentLocation: true,
    }),
  },
});

const loading = reactive({
  isActive: false,
});
const currentLocation = ref({
  lat: null,
  lng: null,
});
const address = ref(null);

const mainMap = async (location) => {
  const google = await loader.load();

  const map = new google.maps.Map(document.getElementById("the-google-map"), {
    center: location,
    zoom: 15,
  });

  let markers = [];
  const marker = new google.maps.Marker({
    position: location,
    map: map,
  });
  markers.push(marker);

  if (props.setting.currentLocation) {
    // let currentLocationButton = document.getElementById("map-current-location");
    currentLocationButton.addEventListener("click", () => {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          (position) => {
            const latLng = {
              lat: position.coords.latitude,
              lng: position.coords.longitude,
            };

            currentLocation.value = latLng;

            for (let i = 0; i < markers.length; i++) {
              markers[i].setMap(null);
            }

            markers = [];
            const marker = new google.maps.Marker({
              position: latLng,
              map: map,
            });
            markers.push(marker);

            window.setTimeout(() => {
              map.setZoom(15);
              map.setCenter(marker.getPosition());
            }, 1000);
            setPosition();
          },
          () => {
            alert("The Geolocation service failed.");
          },
        );
      } else {
        alert("Your browser doesn't support geolocation.");
      }
    });
  }

  if (props.setting.mouseEvent) {
    map.addListener("click", (mapsMouseEvent) => {
      const latLng = mapsMouseEvent.latLng.toJSON();
      currentLocation.value.lat = latLng.lat;
      currentLocation.value.lng = latLng.lng;

      for (let i = 0; i < markers.length; i++) {
        markers[i].setMap(null);
      }

      markers = [];
      const marker = new google.maps.Marker({
        position: latLng,
        map: map,
      });
      markers.push(marker);
      setPosition();
    });
  }

  if (props.setting.autocomplete) {
    // let input = document.getElementById("map-autocomplete-input");
    const autocomplete = new google.maps.places.Autocomplete(input);
    autocomplete.addListener("place_changed", () => {
      const place = autocomplete.getPlace();
      const latLng = {
        lat: place.geometry.location.lat(),
        lng: place.geometry.location.lng(),
      };
      currentLocation.value = latLng;

      for (let i = 0; i < markers.length; i++) {
        markers[i].setMap(null);
      }

      markers = [];
      const marker = new google.maps.Marker({
        position: latLng,
        map: map,
      });
      markers.push(marker);

      window.setTimeout(() => {
        map.setZoom(15);
        map.setCenter(marker.getPosition());
      }, 1000);
      setPosition();
    });
  }
  setPosition();
  loading.isActive = false;
};

const setPosition = () => {
  const other = {
    rodeNo: null,
    block: null,
    area: null,
    city: null,
    zipCode: null,
    state: null,
    country: null,
  };
  const latLngLiteral = new google.maps.LatLng(
    currentLocation.value.lat,
    currentLocation.value.lng,
  );
  const geocoder = new google.maps.Geocoder();
  geocoder
    .geocode({ latLng: latLngLiteral })
    .then((res) => {
      for (let i = 0; i < res.results.length; i++) {
        for (let j = 0; j < res.results[i].address_components.length; j++) {
          if (
            res.results[i].address_components[j].types[0] === "route" &&
            other.rodeNo === null
          ) {
            other.rodeNo = res.results[i].address_components[j].long_name;
          }

          if (
            res.results[i].address_components[j].types[0] === "neighborhood" &&
            res.results[i].address_components[j].types[1] === "political" &&
            other.block === null
          ) {
            other.block = res.results[i].address_components[j].long_name;
          }

          if (
            res.results[i].address_components[j].types[0] === "political" &&
            res.results[i].address_components[j].types[1] === "sublocality" &&
            res.results[i].address_components[j].types[2] ===
              "sublocality_level_1" &&
            other.area === null
          ) {
            other.area = res.results[i].address_components[j].long_name;
          }

          if (
            res.results[i].address_components[j].types[0] === "locality" &&
            res.results[i].address_components[j].types[1] === "political" &&
            other.city === null
          ) {
            other.city = res.results[i].address_components[j].long_name;
          }

          for (
            let k = 0;
            k < res.results[i].address_components[j].types.length;
            k++
          ) {
            if (
              res.results[i].address_components[j].types[k] === "postal_code" &&
              other.zipCode === null
            ) {
              other.zipCode = res.results[i].address_components[j].long_name;
            }
          }

          if (
            res.results[i].address_components[j].types[0] ===
              "administrative_area_level_1" &&
            res.results[i].address_components[j].types[1] === "political" &&
            other.state === null
          ) {
            other.state = res.results[i].address_components[j].long_name;
          }

          if (
            res.results[i].address_components[j].types[0] === "country" &&
            other.country === null
          ) {
            other.country = res.results[i].address_components[j].long_name;
          }
        }
      }

      let formatted_address = "";
      _.forEach(other, (value, index) => {
        if (value !== null && value !== "") {
          formatted_address += value;

          if (index !== "country") {
            formatted_address += ",";
          }
          formatted_address += " ";
        }
      });

      address.value = formatted_address;

      props.position({
        address: address.value,
        other: other,
        location: currentLocation.value,
      });
    })
    .catch(() => {
      props.position({
        address: address.value,
        other: other,
        location: currentLocation.value,
      });
    });
};

onMounted(async () => {
  loading.isActive = true;
  if (
    (props.location.lat === null || props.location.lat === "") &&
    (props.location.lng === null || props.location.lng === "")
  ) {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          currentLocation.value = {
            lat: position.coords.latitude,
            lng: position.coords.longitude,
          };
          mainMap(currentLocation.value);
        },
        () => {
          alert("The Geolocation service failed.");
        },
      );
    } else {
      alert("Your browser doesn't support geolocation.");
    }
  } else {
    currentLocation.value.lat = parseFloat(props.location.lat);
    currentLocation.value.lng = parseFloat(props.location.lng);
    await mainMap(currentLocation.value);
  }
});
</script>

<template>
  <LoadingContentComponent :props="loading" />
  <div class="w-full max-w-[630px] rounded-2xl bg-white">
    <div
      v-if="setting.autocomplete || setting.currentLocation"
      class="mb-4 flex h-12 w-full items-center gap-5 rounded-lg bg-white pl-[18px] pr-2.5 shadow-xs"
    >
      <i class="lab lab-search-normal lab-font-size-24"></i>
      <input
        v-if="setting.autocomplete"
        id="map-autocomplete-input"
        type="text"
        placeholder="Enter a location"
        class="h-full w-full font-public text-lg placeholder:font-public placeholder:text-lg placeholder:font-normal"
      />
      <button
        v-if="setting.currentLocation"
        id="map-current-location"
        type="button"
        class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded bg-primary"
      >
        <i class="lab lab-gps-tracker text-white"></i>
      </button>
    </div>
    <div id="the-google-map" class="h-[300px] w-full rounded-xl"></div>
  </div>
</template>
