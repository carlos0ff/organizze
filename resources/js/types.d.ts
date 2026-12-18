import { route as routeFn } from "ziggy-js";

/**
 * route() global do Ziggy.
 */
declare global {
    var route: typeof routeFn;
}

/**
 * route() nos templates Vue.
 */
declare module "vue" {
    interface ComponentCustomProperties {
        route: typeof routeFn;
    }
}
