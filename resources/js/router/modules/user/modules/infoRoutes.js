import PageAboutUs from "../../../../components/user/pages/info/PageAboutUs.vue";
import PageContactUs from "../../../../components/user/pages/info/PageContactUs.vue";
import PageCookiesPolicy from "../../../../components/user/pages/info/PageCookiesPolicy.vue";

export default {
    path: "/info",
    children:[
        {
            path: "contact-us",
            component: PageContactUs,
            name: "user.contact"
        },
        {
            path: "about-us",
            component: PageAboutUs,
            name: "user.about"
        },
        {
            path: "cookies-policy",
            component: PageCookiesPolicy,
            name: "user.cookies"
        }
    ]
}