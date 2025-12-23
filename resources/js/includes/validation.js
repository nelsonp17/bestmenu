import { 
    Form as VeeForm, Field as VeeField,
    defineRule, ErrorMessage, configure
} from "vee-validate"

import { required, min, max, alpha_spaces as alphaSpaces, email,
    min_value as minValue, max_value as maxValue,
    integer, regex, url
} from "@vee-validate/rules"
import i18n from "@/i18n";

export default {
    install(app) {
        app.component("VeeForm", VeeForm);
        app.component("VeeField", VeeField);
        app.component("ErrorMessage", ErrorMessage);
        
        defineRule('alpha_spaces', alphaSpaces);
        defineRule('required', required)
        defineRule('integer', integer)
        defineRule('min', min)
        defineRule('max', max);
        defineRule('email', email)
        defineRule("min_value", minValue);
        defineRule("max_value", maxValue);
        defineRule('regex', regex);
        defineRule('url', url);
        defineRule('restaurant_name', regex);

        configure({
            generateMessage: (ctx) => {
                const t = i18n.global.t;

                return ctx.rule?.name
                    ? t(`error.${ctx.rule.name}`)
                    : `The field ${ctx.field} is invalid`
            },
            validateOnBlur: true,
            validateOnChange: true,
            validateOnInput: false,
            validateOnModelUpdate: true
        })

    }
}