import { useToast } from "vue-toastification";

export function useToastServiceTenant() {
  const toast = useToast();

  const success = (detail, life = 3000) => {
    toast.success(detail, {
      timeout: life,
      hideProgressBar: false,
      closeOnClick: true,
      pauseOnHover: true,
      draggable: true,
    });
  };

  const info = (detail, life = 3000) => {
    toast.info(detail, {
      timeout: life,
      hideProgressBar: false,
      closeOnClick: true,
      pauseOnHover: true,
      draggable: true,
    });
  };

  const warning = (detail, life = 3000) => {
    toast.warning(detail, {
      timeout: life,
      hideProgressBar: false,
      closeOnClick: true,
      pauseOnHover: true,
      draggable: true,
    });
  };

  const error = (detail, life = 3000) => {
    toast.error(detail, {
      timeout: life,
      hideProgressBar: false,
      closeOnClick: true,
      pauseOnHover: true,
      draggable: true,
    });
  };

  const secondary = (detail, life = 3000) => {
    toast(detail, {
      type: "default",
      timeout: life,
      hideProgressBar: false,
      closeOnClick: true,
      pauseOnHover: true,
      draggable: true,
    });
  };

  const contrast = (detail, life = 3000) => {
    toast(detail, {
      type: "default",
      timeout: life,
      hideProgressBar: false,
      closeOnClick: true,
      pauseOnHover: true,
      draggable: true,
    });
  };

  return {
    success,
    info,
    warning,
    error,
    secondary,
    contrast,
  };
}
