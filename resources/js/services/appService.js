import VueSimpleAlert from "vue3-simple-alert";
import { useAuthStore } from "../stores/auth"; // Importar el auth store de Pinia
import statusEnum from "../enums/modules/statusEnum";
import statusLetterSectionsEnum from "../enums/modules/statusLetterSectionsEnum";
import orderStatusEnum from "../enums/modules/orderStatusEnum";
import reserveStatusEnum from "../enums/modules/reserveStatusEnum";
import askEnum from "../enums/modules/askEnum";
import taxTypeEnum from "../enums/modules/taxTypeEnum";
import currencyPositionEnum from "../enums/modules/currencyPositionEnum";
import i18n from "../i18n";

const t = i18n.global.t;

export default {
  t: i18n.global.t,
  sideDrawerShow: function (id = ".backdrop") {
    const drawerDivs = document?.querySelectorAll(".drawer");
    const drawerSets = document?.querySelectorAll("[data-drawer]");
    drawerSets?.forEach((drawerSet) => {
      const targetElm = document?.querySelector(drawerSet?.dataset?.drawer);
      drawerSets?.forEach((drawerBtn) =>
        drawerBtn?.classList?.remove("active"),
      );
      drawerDivs?.forEach((drawerDiv) =>
        drawerDiv?.classList?.remove("active"),
      );
      targetElm?.classList?.add("active");
      drawerSet?.classList?.add("active");
      document.body.style.overflowY = "hidden";
      document?.querySelector(id)?.classList?.add("active");
    });
  },
  sideDrawerHide: function (id = ".backdrop") {
    const drawerDivs = document?.querySelectorAll(".drawer");
    const drawerSets = document?.querySelectorAll("[data-drawer]");
    document?.querySelectorAll("#sidebar")?.forEach((closeBtn) => {
      drawerSets?.forEach((drawerBtn) =>
        drawerBtn?.classList?.remove("active"),
      );
      drawerDivs?.forEach((drawerDiv) =>
        drawerDiv?.classList?.remove("active"),
      );
      document?.querySelector(id)?.classList?.remove("active");
      document.body.style.overflowY = "auto";
    });
  },

  modalShow: function (id = ".modal") {
    let modalButton = document?.querySelectorAll("[data-modal]");
    modalButton?.forEach((modalBtn) => {
      const modalTarget = document?.querySelector(id);
      modalTarget?.classList?.add("active");
      document.body.style.overflowY = "hidden";
    });
  },

  modalHide: function (id = ".modal") {
    let modalDivs = document?.querySelectorAll(id);
    document.body.style.overflowY = "auto";
    modalDivs?.forEach((modalDiv) => modalDiv?.classList?.remove("active"));
  },

  // phoneNumberWithCountryCode: function (e) {
  //   let char = String.fromCharCode(e.keyCode);
  //   if (/^[+]?[0-9]*$/.test(char)) return true;
  //   else e.preventDefault();
  // },

  phoneNumber: function (e) {
    let char = String.fromCharCode(e.keyCode);
    if (/^[0-9]*$/.test(char)) return true;
    else e.preventDefault();
  },

  onlyNumber: function (e) {
    let res =
      (e.charCode !== 8 && e.charCode === 0) ||
      (e.charCode >= 48 && e.charCode <= 57);
    if (res) return true;
    else e.preventDefault();
  },

  floatNumber: function (e) {
    let char = String.fromCharCode(e.keyCode);
    if (/^[.]?[0-9]*$/.test(char)) return true;
    else e.preventDefault();
  },

  currencyFormat(amount, decimal, currency, position) {
    if (position === currencyPositionEnum.LEFT) {
      return currency + parseFloat(amount).toFixed(decimal);
    } else {
      return parseFloat(amount).toFixed(decimal) + currency;
    }
  },

  destroyConfirmation: function () {
    // console.log(t);
    return new VueSimpleAlert.confirm(
      t("message.destroy_confirmation_message"),
      t("message.confirmation_title"),
      "warning",
      {
        confirmButtonText: t("message.destroy_confirm_button_text"),
        cancelButtonText: t("message.cancel_button_text"),
        confirmButtonColor: "#696cff",
        cancelButtonColor: "#8592a3",
      },
    );
  },

  exitRestaurant: function () {
    // console.log(t);
    return new VueSimpleAlert.confirm(
      "Estas seguro de que quieres salir del restaurante?",
      t("message.confirmation_title"),
      "warning",
      {
        confirmButtonText: t("message.destroy_confirm_button_text"),
        cancelButtonText: t("message.cancel_button_text"),
        confirmButtonColor: "#696cff",
        cancelButtonColor: "#8592a3",
      },
    );
  },

  downloadAppConfirmation: function () {
    const customStyle = document.createElement("style");
    customStyle.innerHTML = `
            .swal2-title {
                font-size: 22px !important;
            }
        `;
    document.head.appendChild(customStyle);

    return new VueSimpleAlert.confirm(
      "",
      t("message.download_app_confirmation_message"),
      "info",
      {
        confirmButtonText: t("message.yes_download"),
        cancelButtonText: t("message.cancel_button_text"),
        confirmButtonColor: "#696cff",
        cancelButtonColor: "#8592a3",
      },
    );
  },
  acceptOrder: function (
    title = t("message.accept_order_message"),
    subTitle = t("message.confirmation_title"),
    confirmButtonText = t("message.accept_confirm_button_text"),
  ) {
    return new VueSimpleAlert.confirm(title, subTitle, "warning", {
      confirmButtonText,
      cancelButtonText: t("message.cancel_button_text"),
      confirmButtonColor: "#696cff",
      cancelButtonColor: "#8592a3",
    });
  },
  cancelOrder: function () {
    return new VueSimpleAlert.confirm(
      t("message.cancel_order_message"),
      t("message.confirmation_title"),
      "warning",
      {
        confirmButtonText: t("message.cancel_confirm_button_text"),
        cancelButtonText: t("message.cancel_button_text"),
        confirmButtonColor: "#696cff",
        cancelButtonColor: "#8592a3",
      },
    );
  },

  distance: function (lat1, lng1, lat2, lng2) {
    let radiationLat1 = (Math.PI * lat1) / 180;
    let radiationLat2 = (Math.PI * lat2) / 180;
    let theta = lng1 - lng2;
    let radiationTheta = (Math.PI * theta) / 180;
    let distance =
      Math.sin(radiationLat1) * Math.sin(radiationLat2) +
      Math.cos(radiationLat1) *
        Math.cos(radiationLat2) *
        Math.cos(radiationTheta);
    distance = Math.acos(distance);
    distance = (distance * 180) / Math.PI;
    distance = distance * 60 * 1.1515;
    distance = distance * 1.609344;
    return distance;
  },

  recursiveRouter: function (routes, permission) {
    // Validación de parámetros
    if (!Array.isArray(routes) || !Array.isArray(permission)) {
      console.warn("recursiveRouter: routes y permission deben ser arrays");
      return routes;
    }

    return routes.map((route) => {
      // Copia profunda de la ruta para no mutar la original
      const routeCopy = { ...route };

      if (routeCopy.meta?.permissionUrl) {
        // Buscar el permiso correspondiente
        const matchingPermission = permission.find(
          (p) => p.url === routeCopy.meta.permissionUrl,
        );

        if (matchingPermission) {
          routeCopy.meta = {
            ...routeCopy.meta,
            access: matchingPermission.access,
            title: matchingPermission.title,
          };
        }
      }

      // Procesar rutas hijas recursivamente
      if (Array.isArray(routeCopy.children)) {
        routeCopy.children = this.recursiveRouter(
          routeCopy.children,
          permission,
        );
      }

      return routeCopy;
    });
  },

  textShortener: function (text, number = 30) {
    if (text) {
      if (!(text.length < number)) {
        return text.substring(0, number) + "..";
      }
    }
    return text;
  },
  statusClass: function (status) {
    if (status === statusEnum.ACTIVE) {
      return "db-table-badge text-green-600 bg-green-100";
    } else {
      return "db-table-badge text-red-600 bg-red-100";
    }
  },

  statusClassLetterSections: function (status) {
    if (status === statusLetterSectionsEnum.ACTIVE) {
      return "db-table-badge text-green-600 bg-green-100";
    } else {
      return "db-table-badge text-red-600 bg-red-100";
    }
  },

  reserveStatusClass: function (status) {
    if (status === reserveStatusEnum.PENDING) {
      return "db-table-badge font-rubik font-medium text-amarillo bg-amarillo-light uppercase";
    } else if (status === reserveStatusEnum.TO_ASSIGN) {
      return "db-table-badge font-rubik font-medium text-positive bg-positive-light uppercase";
    } else if (status === reserveStatusEnum.COMPLETED) {
      return "db-table-badge font-rubik font-medium text-primary bg-primary-light uppercase";
    } else if (status === reserveStatusEnum.CANCELLED) {
      return "db-table-badge font-rubik font-medium text-negative bg-negative-light uppercase";
    } else {
      return "db-table-badge font-rubik font-medium text-gray-600 bg-gray-100 uppercase";
    }
  },

  orderStatusClass: function (status) {
    if (
      status == orderStatusEnum.ACCEPT ||
      status == orderStatusEnum.PROCESSING
    ) {
      return "py-0.5 px-2 rounded-full text-[10px] font-rubik leading-4 first-letter:capitalize whitespace-nowrap text-[#2AC769] bg-[#CBFFE0]";
    } else if (status == orderStatusEnum.PENDING) {
      return "py-0.5 px-2 rounded-full text-[10px] font-rubik leading-4 first-letter:capitalize whitespace-nowrap text-[#F6A609] bg-[#FFEEC6]";
    } else if (status == orderStatusEnum.OUT_FOR_DELIVERY) {
      return "py-0.5 px-2 rounded-full text-[10px] font-rubik leading-4 first-letter:capitalize whitespace-nowrap text-[#008BBA] bg-[#BDEFFF]";
    } else if (status == orderStatusEnum.DELIVERED) {
      return "py-0.5 px-2 rounded-full text-[10px] font-rubik leading-4 first-letter:capitalize whitespace-nowrap text-primary bg-[#FFD7E7]";
    } else {
      return "py-0.5 px-2 rounded-full text-[10px] font-rubik leading-4 first-letter:capitalize whitespace-nowrap text-[#FB4E4E] bg-[#FFDADA]";
    }
  },

  askClass: function (ask) {
    if (ask === askEnum.YES) {
      return "db-table-badge text-green-600 bg-green-100";
    } else {
      return "db-table-badge text-red-600 bg-red-100";
    }
  },

  taxTypeClass: function (type) {
    if (type === taxTypeEnum.FIXED) {
      return "db-table-badge text-blue-500 bg-blue-100";
    } else {
      return "db-table-badge text-orange-500 bg-orange-100";
    }
  },

  requestHandler: function (requests) {
    let i = 1;
    let what = "?";
    let response = "";

    for (let request in requests) {
      if (requests[request] !== "" && requests[request] !== null) {
        if (Array.isArray(requests[request])) {
          // Manejar arrays convirtiéndolos en parámetros múltiples
          requests[request].forEach(value => {
            if (value !== "" && value !== null) {
              if (i !== 1) {
                response += "&";
              }
              response += request + "[]=" + encodeURIComponent(value);
              i++;
            }
          });
        } else {
          if (i !== 1) {
            response += "&";
          }
          response += request + "=" + encodeURIComponent(requests[request]);
          i++;
        }
      }
    }

    if (response) {
      response = what + response;
    }

    return response;
  },

  responsiveLoad: function () {
    let mainHeader = document?.querySelector(".db-header");
    let subHeader = document?.querySelector(".sub-header");
    let mainHeight = mainHeader?.scrollHeight;

    if (subHeader) {
      subHeader.style.top = `${mainHeight}px`;
    }
  },

  permissionChecker: function (permissionName) {
    let i,
      authStore = useAuthStore(), // Obtener instancia del store de Pinia
      permissions = authStore.authPermission; // Acceder al estado directamente
    for (i = 0; i < permissions.length; i++) {
      if (typeof permissions[i].name !== "undefined" && permissions[i].name) {
        if (permissions[i].name === permissionName) {
          return permissions[i].access;
        }
      }
    }
  },

  formDataShow: function (formData) {
    for (let pair of formData.entries()) {
      console.log(pair[0] + " : " + pair[1]);
    }
  },
};
