import React, { lazy, Suspense } from "react";
import { BrowserRouter, Route, Link, Switch } from "react-router-dom";
import { routers } from "../routers/router";

const routeLoaders = {
    'sv/danh-gia': () => import('../pages/sv/danh-gia'),
    'sv/cbl/danh-gia': () => import('../pages/sv/cbl/danh-gia'),
    'sv/cbl/danh-gia-sv': () => import('../pages/sv/cbl/danh-gia-sv'),
    'gv/diem-ren-luyen': () => import('../pages/gv/diem-ren-luyen'),
    'gv/diem-ren-luyen-sv': () => import('../pages/gv/diem-ren-luyen-sv'),
    'admin/DM_DiemRenLuyen': () => import('../pages/admin/DM_DiemRenLuyen'),
    'admin/DM_MauTieuChi': () => import('../pages/admin/DM_MauTieuChi'),
    'admin/DM_HocKy': () => import('../pages/admin/DM_HocKy'),
    '404': () => import('../pages/404'),
};

const Components = {};

routers.forEach(route => {
    const loader = routeLoaders[route.component] || routeLoaders['404'];
    Components[route.component] = lazy(loader);
});

// console.log(Components)

const AppRouter = () => {
    return (
        <BrowserRouter>
            <Suspense fallback="Loading...">
                <Switch>
                    {
                        routers.map((r, index) => (
                            <Route
                                key={index}
                                exact={r.exact}
                                path={r.path}
                                component={Components[r.component]}
                            />
                        ))
                    }
                </Switch>
            </Suspense>
        </BrowserRouter>
    )
}

export default AppRouter