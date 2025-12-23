import { createI18n } from "vue-i18n";
import es from "./languages/es.json";
import en from "./languages/en.json";

// function loadMessages() {
//     // const context  = require.context(`./languages${/[a-z0-9-_]+\.json$/i}`);
//     const context = import.meta.glob("./languages/*.json");

//     const messages = context
//         .keys()
//         .map((key) => ({key, locale: key.match(/[a-z0-9-_]+/i)[0]}))
//         .reduce((messages, {key, locale}) => {
//             messages[locale] = context[key];
//             return messages
//         }, {});

//     return {messages};
// }

// const {messages} = loadMessages();

const i18n = createI18n({
  legacy: false,
  locale: "es",
  fallbackLocale: "es",
  messages: {
    en,
    es,
  },
});

export default i18n;
