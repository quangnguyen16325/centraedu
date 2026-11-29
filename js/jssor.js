/*Jssor*/
(function(j, i, b, h, c, g, n) { /*! Jssor */
    $Jssor$ = j.$Jssor$ = j.$Jssor$ || {};
    new(function() {});
    var o = function() {
            var b = this,
                a = {};
            b.vb = b.addEventListener = function(b, c) {
                if (typeof c != "function") return;
                if (!a[b]) a[b] = [];
                a[b].push(c)
            };
            b.removeEventListener = function(e, d) {
                var b = a[e];
                if (typeof d != "function") return;
                else if (!b) return;
                for (var c = 0; c < b.length; c++)
                    if (d == b[c]) {
                        b.splice(c, 1);
                        return
                    }
            };
            b.q = function(e) {
                var c = a[e],
                    d = [];
                if (!c) return;
                for (var b = 1; b < arguments.length; b++) d.push(arguments[b]);
                for (var b = 0; b < c.length; b++) try {
                    c[b].apply(j, d)
                } catch (f) {}
            }
        },
        k;
    (function() {
        k = function(a, b) {
            this.x = typeof a == "number" ? a : 0;
            this.y = typeof b == "number" ? b : 0
        };
    })();
    var d = {
            g: function(a) {
                return a
            },
            Pb: function(a) {
                return -b.cos(a * b.PI) / 2 + .5
            },
            he: function(a) {
                return -a * (a - 2)
            },
            f: function(a) {
                return a * a * a
            },
            uc: function(a) {
                return (a -= 1) * a * a + 1
            }
        },
        s = {
            Mc: function(a) {
                return (a & 3) > 0
            },
            Wc: function(a) {
                return (a & 12) > 0
            }
        },
        w = {
            Ud: 37,
            Pd: 39
        },
        q, p = {
            Se: 0,
            Te: 1,
            Ze: 2,
            af: 3,
            Xe: 4,
            Ye: 5
        },
        C = 1,
        y = 2,
        A = 3,
        z = 4,
        B = 5,
        m, a = new function() {
            var d = this,
                m = p.Se,
                e = 0,
                s = 0,
                U = 0,
                w = 0,
                gb = navigator.appName,
                f = navigator.userAgent;

            function F() {
                if (!m)
                    if (gb == "Microsoft Internet Explorer" && !!j.attachEvent && !!j.ActiveXObject) {
                        var d = f.indexOf("MSIE");
                        m = p.Te;
                        s = parseFloat(f.substring(d + 5, f.indexOf(";", d))); /*@cc_on U=@_jscript_version@*/ ;
                        e = i.documentMode || s
                    } else if (gb == "Netscape" && !!j.addEventListener) {
                    var c = f.indexOf("Firefox"),
                        a = f.indexOf("Safari"),
                        h = f.indexOf("Chrome"),
                        b = f.indexOf("AppleWebKit");
                    if (c >= 0) {
                        m = p.Ze;
                        e = parseFloat(f.substring(c + 8))
                    } else if (a >= 0) {
                        var k = f.substring(0, a).lastIndexOf("/");
                        m = h >= 0 ? p.Xe : p.af;
                        e = parseFloat(f.substring(k + 1, a))
                    }
                    if (b >= 0) w = parseFloat(f.substring(b + 12))
                } else {
                    var g = /(opera)(?:.*version|)[ \/]([\w.]+)/i.exec(f);
                    if (g) {
                        m = p.Ye;
                        e = parseFloat(g[2])
                    }
                }
            }

            function r() {
                F();
                return m == C
            }

            function I() {
                return r() && (e < 6 || i.compatMode == "BackCompat")
            }

            function ab() {
                F();
                return m == y
            }

            function P() {
                F();
                return m == A
            }

            function mb() {
                F();
                return m == z
            }

            function ob() {
                F();
                return m == B
            }

            function W() {
                return P() && w > 534 && w < 535
            }

            function v() {
                return r() && e < 9
            }
            var D;

            function t(a) {
                if (!D) {
                    o(["transform", "WebkitTransform", "msTransform", "MozTransform", "OTransform"], function(b) {
                        if (!d.cd(a.style[b])) {
                            D = b;
                            return c
                        }
                    });
                    D = D || "transform"
                }
                return D
            }

            function eb(a) {
                return Object.prototype.toString.call(a)
            }
            var L;

            function o(a, c) {
                if (eb(a) == "[object Array]") {
                    for (var b = 0; b < a.length; b++)
                        if (c(a[b], b, a)) break
                } else
                    for (var d in a)
                        if (c(a[d], d, a)) break
            }

            function pb() {
                if (!L) {
                    L = {};
                    o(["Boolean", "Number", "String", "Function", "Array", "Date", "RegExp", "Object"], function(a) {
                        L["[object " + a + "]"] = a.toLowerCase()
                    })
                }
                return L
            }

            function x(a) {
                return a == h ? String(a) : pb()[eb(a)] || "object"
            }

            function fb(b, a) {
                setTimeout(b, a || 0)
            }

            function K(b, d, c) {
                var a = !b || b == "inherit" ? "" : b;
                o(d, function(c) {
                    var b = c.exec(a);
                    if (b) {
                        var d = a.substr(0, b.index),
                            e = a.substr(b.lastIndex + 1, a.length - (b.lastIndex + 1));
                        a = d + e
                    }
                });
                a = c + (a.indexOf(" ") != 0 ? " " : "") + a;
                return a
            }

            function bb(b, a) {
                if (e < 9) b.style.filter = a
            }

            function jb(b, a, c) {
                if (U < 9) {
                    var f = b.style.filter,
                        h = new RegExp(/[\s]*progid:DXImageTransform\.Microsoft\.Matrix\([^\)]*\)/g),
                        g = a ? "progid:DXImageTransform.Microsoft.Matrix(M11=" + a[0][0] + ", M12=" + a[0][1] + ", M21=" + a[1][0] + ", M22=" + a[1][1] + ", SizingMethod='auto expand')" : "",
                        e = K(f, [h], g);
                    bb(b, e);
                    d.hd(b, c.y);
                    d.ad(b, c.x)
                }
            }
            d.Jb = r;
            d.ed = ab;
            d.We = P;
            d.U = mb;
            d.dc = ob;
            d.db = v;
            d.jb = function() {
                return e
            };
            d.bf = function() {
                return s || e
            };
            d.ic = function() {
                return w
            };
            d.r = fb;
            d.kb = function(a) {
                if (d.cf(a)) a = i.getElementById(a);
                return a
            };
            d.mb = function(a) {
                return a ? a : j.event
            };
            d.Fc = function(a) {
                a = d.mb(a);
                return a.target || a.srcElement || i
            };
            d.Ec = function(a) {
                a = d.mb(a);
                var b = new k;
                if (a.type == "DOMMouseScroll" && ab() && e < 3) {
                    b.x = a.screenX;
                    b.y = a.screenY
                } else if (typeof a.pageX == "number") {
                    b.x = a.pageX;
                    b.y = a.pageY
                } else if (typeof a.clientX == "number") {
                    b.x = a.clientX + i.body.scrollLeft + i.documentElement.scrollLeft;
                    b.y = a.clientY + i.body.scrollTop + i.documentElement.scrollTop
                }
                return b
            };

            function G(c, d, a) {
                if (a != n) c.style[d] = a;
                else {
                    var b = c.currentStyle || c.style;
                    a = b[d];
                    if (a == "" && j.getComputedStyle) {
                        b = c.ownerDocument.defaultView.getComputedStyle(c, h);
                        b && (a = b.getPropertyValue(d) || b[d])
                    }
                    return a
                }
            }

            function R(b, c, a, d) {
                if (a != n) {
                    d && (a += "px");
                    G(b, c, a)
                } else return parseFloat(G(b, c))
            }

            function l(d, a) {
                var b = a & 4,
                    c = a ? R : G;
                return function(e, a) {
                    return c(e, d, a, b)
                }
            }

            function lb(b) {
                if (r() && s < 9) {
                    var a = /opacity=([^)]*)/.exec(b.style.filter || "");
                    return a ? parseFloat(a[1]) / 100 : 1
                } else return parseFloat(b.style.opacity || "1")
            }

            function nb(c, a, f) {
                if (r() && s < 9) {
                    var h = c.style.filter || "",
                        i = new RegExp(/[\s]*alpha\([^\)]*\)/g),
                        e = b.round(100 * a),
                        d = "";
                    if (e < 100 || f) d = "alpha(opacity=" + e + ") ";
                    var g = K(h, [i], d);
                    bb(c, g)
                } else c.style.opacity = a == 1 ? "" : b.round(a * 100) / 100
            }

            function T(g, c) {
                var f = c.A || 0,
                    e = c.G == n ? 1 : c.G;
                if (v()) {
                    var k = d.Ge(f / 180 * b.PI, e, e);
                    jb(g, !f && e == 1 ? h : k, d.Fe(k, c.ob, c.sb))
                } else {
                    var i = t(g);
                    if (i) {
                        var j = "rotate(" + f % 360 + "deg) scale(" + e + ")";
                        if (a.U() && w > 535) j += " perspective(2000px)";
                        g.style[i] = j
                    }
                }
            }
            d.ye = function(b, a) {
                if (W()) fb(d.X(h, T, b, a));
                else T(b, a)
            };
            d.xe = function(b, c) {
                var a = t(b);
                if (a) b.style[a + "Origin"] = c
            };
            d.Be = function(a, c) {
                if (r() && s < 9 || s < 10 && I()) a.style.zoom = c == 1 ? "" : c;
                else {
                    var b = t(a);
                    if (b) {
                        var f = "scale(" + c + ")",
                            e = a.style[b],
                            g = new RegExp(/[\s]*scale\(.*?\)/g),
                            d = K(e, [g], f);
                        a.style[b] = d
                    }
                }
            };
            d.He = function(a) {
                if (!a.style[t(a)] || a.style[t(a)] == "none") a.style[t(a)] = "perspective(2000px)"
            };
            d.Oe = function(a) {
                a.style[t(a)] = "none"
            };
            d.yc = function(b, a) {
                return function(c) {
                    c = d.mb(c);
                    var f = c.type,
                        e = c.relatedTarget || (f == "mouseout" ? c.toElement : c.fromElement);
                    (!e || e !== a && !d.Je(a, e)) && b(c)
                }
            };
            d.z = function(a, c, e, b) {
                a = d.kb(a);
                if (a.addEventListener) {
                    c == "mousewheel" && a.addEventListener("DOMMouseScroll", e, b);
                    a.addEventListener(c, e, b)
                } else if (a.attachEvent) {
                    a.attachEvent("on" + c, e);
                    b && a.setCapture && a.setCapture()
                }
            };
            d.Ke = function(a, c, e, b) {
                a = d.kb(a);
                if (a.removeEventListener) {
                    c == "mousewheel" && a.removeEventListener("DOMMouseScroll", e, b);
                    a.removeEventListener(c, e, b)
                } else if (a.detachEvent) {
                    a.detachEvent("on" + c, e);
                    b && a.releaseCapture && a.releaseCapture()
                }
            };
            d.S = function(a) {
                a = d.mb(a);
                a.preventDefault && a.preventDefault();
                a.cancel = c;
                a.returnValue = g
            };
            d.Jc = function(a) {
                a = d.mb(a);
                a.stopPropagation && a.stopPropagation();
                a.cancelBubble = c
            };
            d.X = function(e, d) {
                for (var b = [], a = 2; a < arguments.length; a++) b.push(arguments[a]);
                var c = function() {
                    for (var c = b.concat([]), a = 0; a < arguments.length; a++) c.push(arguments[a]);
                    return d.apply(e, c)
                };
                return c
            };
            d.Re = function(a) {
                return a.textContent || a.innerText
            };
            d.Qe = function(a) {
                a.innerHTML = ""
            };
            d.pb = function(c) {
                for (var b = [], a = c.firstChild; a; a = a.nextSibling) a.nodeType == 1 && b.push(a);
                return b
            };

            function S(a, c, b, f) {
                if (!b) b = "u";
                for (a = a ? a.firstChild : h; a; a = a.nextSibling)
                    if (a.nodeType == 1) {
                        if (d.Z(a, b) == c) return a;
                        if (f) {
                            var e = S(a, c, b, f);
                            if (e) return e
                        }
                    }
            }
            d.Q = S;

            function X(a, c, d) {
                for (a = a ? a.firstChild : h; a; a = a.nextSibling)
                    if (a.nodeType == 1) {
                        if (a.tagName == c) return a;
                        if (d) {
                            var b = X(a, c, d);
                            if (b) return b
                        }
                    }
            }
            d.rd = X;

            function Y(a, d, f) {
                var b = [];
                for (a = a ? a.firstChild : h; a; a = a.nextSibling)
                    if (a.nodeType == 1) {
                        (!d || a.tagName == d) && b.push(a);
                        if (f) {
                            var e = Y(a, d, c);
                            if (e.length) b = b.concat(e)
                        }
                    }
                return b
            }
            d.nd = Y;
            d.w = function(c) {
                for (var b = 1; b < arguments.length; b++) {
                    var a = arguments[b];
                    if (a)
                        for (var d in a) c[d] = a[d]
                }
                return c
            };
            d.cd = function(a) {
                return x(a) == "undefined"
            };
            d.Ac = function(a) {
                return x(a) == "function"
            };
            d.Ed = Array.isArray || function(a) {
                return x(a) == "array"
            };
            d.cf = function(a) {
                return x(a) == "string"
            };
            d.fc = function(a) {
                return !isNaN(parseFloat(a)) && isFinite(a)
            };
            d.j = o;
            d.Mb = function(a) {
                return d.Hd("DIV", a)
            };
            d.Hd = function(b, a) {
                a = a || i;
                return a.createElement(b)
            };
            d.qb = function() {};
            d.Dc = function(a, b) {
                return a.getAttribute(b)
            };
            d.Z = function(a, b) {
                return d.Dc(a, b) || d.Dc(a, "data-" + b)
            };
            d.Jd = function(b, c, a) {
                b.setAttribute(c, a)
            };
            d.vd = function(a) {
                return a.className
            };
            d.wd = function(b, a) {
                b.className = a || ""
            };
            d.ud = function(a) {
                return a.parentNode
            };
            d.F = function(a) {
                d.eb(a, "none")
            };
            d.C = function(a, b) {
                d.eb(a, b == g ? "none" : "")
            };
            d.Kd = function(b, a) {
                b.removeAttribute(a)
            };
            d.yd = function() {
                return r() && e < 10
            };
            d.Bd = function(d, c) {
                if (c) d.style.clip = "rect(" + b.round(c.b) + "px " + b.round(c.s) + "px " + b.round(c.t) + "px " + b.round(c.c) + "px)";
                else {
                    var g = d.style.cssText,
                        f = [new RegExp(/[\s]*clip: rect\(.*?\)[;]?/i), new RegExp(/[\s]*cliptop: .*?[;]?/i), new RegExp(/[\s]*clipright: .*?[;]?/i), new RegExp(/[\s]*clipbottom: .*?[;]?/i), new RegExp(/[\s]*clipleft: .*?[;]?/i)],
                        e = K(g, f, "");
                    a.Sb(d, e)
                }
            };
            d.N = function() {
                return +new Date
            };
            d.P = function(b, a) {
                b.appendChild(a)
            };
            d.Ub = function(c, b, a) {
                c.insertBefore(b, a)
            };
            d.jd = function(b, a) {
                b.removeChild(a)
            };
            d.xd = function(b, a) {
                o(a, function(a) {
                    d.jd(b, a)
                })
            };
            d.td = function(a) {
                d.xd(a, d.pb(a))
            };
            d.Je = function(b, a) {
                var c = i.body;
                while (a && b != a && c != a) try {
                    a = a.parentNode
                } catch (d) {
                    return g
                }
                return b == a
            };
            d.M = function(b, a) {
                return b.cloneNode(a)
            };

            function N(a) {
                if (a) {
                    var b = a.Oc;
                    if (b & 1) a.x = a.bd || 1;
                    if (b & 2) a.x = -a.bd || -1;
                    if (b & 4) a.y = a.Yc || 1;
                    if (b & 8) a.y = -a.Yc || -1;
                    N(a.Ab)
                }
            }
            d.cc = function(a) {
                if (a) {
                    for (var b = 0; b < a.length; b++) N(a[b]);
                    for (var c in a) N(a[c])
                }
            };

            function O(b, a, c) {
                a.onload = h;
                a.abort = h;
                b && b(a, c)
            }
            d.lb = function(f, b) {
                if (d.dc() && e < 11.6 || !f) O(b, h);
                else {
                    var a = new Image;
                    a.onload = d.X(h, O, b, a);
                    a.onabort = d.X(h, O, b, a, c);
                    a.src = f
                }
            };
            d.Dd = function(e, b, f) {
                var d = e.length + 1;

                function c(a) {
                    d--;
                    if (b && a && a.src == b.src) b = a;
                    !d && f && f(b)
                }
                a.j(e, function(b) {
                    a.lb(b.src, c)
                });
                c()
            };
            d.ec = G;
            d.fb = l("overflow");
            d.nb = l("top", 4);
            d.tb = l("left", 4);
            d.H = l("width", 4);
            d.L = l("height", 4);
            d.ad = l("marginLeft", 4);
            d.hd = l("marginTop", 4);
            d.I = l("position");
            d.eb = l("display");
            d.K = l("zIndex", 1);
            d.gb = function(b, a, c) {
                if (a != n) nb(b, a, c);
                else return lb(b)
            };
            d.Sb = function(a, b) {
                if (b != n) a.style.cssText = b;
                else return a.style.cssText
            };
            var Q = {
                    a: d.gb,
                    b: d.nb,
                    c: d.tb,
                    Y: d.H,
                    W: d.L,
                    yb: d.I,
                    qf: d.eb,
                    ab: d.K
                },
                u;

            function J() {
                if (!u) u = d.w({
                    rf: d.hd,
                    sf: d.ad,
                    h: d.Bd,
                    Lb: d.ye
                }, Q);
                return u
            }

            function Z() {
                J();
                u.Lb = u.Lb;
                return u
            }
            d.pd = J;
            d.E = function(c, b) {
                var a = J();
                o(b, function(d, b) {
                    a[b] && a[b](c, d)
                })
            };
            d.od = function(b, a) {
                Z();
                d.E(b, a)
            };
            q = new function() {
                var a = this;

                function b(d, g) {
                    for (var j = d[0].length, i = d.length, h = g[0].length, f = [], c = 0; c < i; c++)
                        for (var k = f[c] = [], b = 0; b < h; b++) {
                            for (var e = 0, a = 0; a < j; a++) e += d[c][a] * g[a][b];
                            k[b] = e
                        }
                    return f
                }
                a.Cb = function(d, c) {
                    var a = b(d, [
                        [c.x],
                        [c.y]
                    ]);
                    return new k(a[0][0], a[1][0])
                }
            };
            d.Ge = function(d, a, c) {
                var e = b.cos(d),
                    f = b.sin(d);
                return [
                    [e * a, -f * c],
                    [f * a, e * c]
                ]
            };
            d.Fe = function(d, c, a) {
                var e = q.Cb(d, new k(-c / 2, -a / 2)),
                    f = q.Cb(d, new k(c / 2, -a / 2)),
                    g = q.Cb(d, new k(c / 2, a / 2)),
                    h = q.Cb(d, new k(-c / 2, a / 2));
                return new k(b.min(e.x, f.x, g.x, h.x) + c / 2, b.min(e.y, f.y, g.y, h.y) + a / 2)
            }
        };
    m = function(n, m, f, O, z, x) {
        n = n || 0;
        var e = this,
            r, o, p, y, A = 0,
            C, M, L, D, k = 0,
            t = 0,
            E, l = n,
            j, i, q, u = [],
            B;

        function I(b) {
            j += b;
            i += b;
            l += b;
            k += b;
            t += b;
            a.j(u, function(a) {
                a, a.Db(b)
            })
        }

        function N(a, b) {
            var c = a - j + n * b;
            I(c);
            return i
        }

        function w(w, G) {
            var n = w;
            if (q && (n >= i || n <= j)) n = ((n - j) % q + q) % q + j;
            if (!E || y || G || k != n) {
                var p = b.min(n, i);
                p = b.max(p, j);
                if (!E || y || G || p != t) {
                    if (x) {
                        var d = x;
                        if (z) {
                            var s = (p - l) / (m || 1);
                            if (f.Cd && a.U() && m) s = b.round(s / 16 * m) * 16 / m;
                            if (f.qc) s = 1 - s;
                            d = {};
                            for (var o in x) {
                                var R = M[o] || 1,
                                    J = L[o] || [0, 1],
                                    g = (s - J[0]) / J[1];
                                g = b.min(b.max(g, 0), 1);
                                g = g * R;
                                var H = b.floor(g);
                                if (g != H) g -= H;
                                var Q = C[o] || C.J,
                                    I = Q(g),
                                    r, K = z[o],
                                    F = x[o];
                                if (a.fc(F)) r = K + (F - K) * I;
                                else {
                                    r = a.w({
                                        D: {}
                                    }, z[o]);
                                    a.j(F.D, function(c, b) {
                                        var a = c * I;
                                        r.D[b] = a;
                                        r[b] += a
                                    })
                                }
                                d[o] = r
                            }
                        }
                        if (z.p) d.Lb = {
                            A: d.A || 0,
                            G: d.p,
                            ob: f.ob,
                            sb: f.sb
                        };
                        if (x.h && f.Fb) {
                            var v = d.h.D,
                                D = (v.b || 0) + (v.t || 0),
                                A = (v.c || 0) + (v.s || 0);
                            d.c = (d.c || 0) + A;
                            d.b = (d.b || 0) + D;
                            d.h.c -= A;
                            d.h.s -= A;
                            d.h.b -= D;
                            d.h.t -= D
                        }
                        if (d.h && a.yd() && !d.h.b && !d.h.c && d.h.s == f.ob && d.h.t == f.sb) d.h = h;
                        a.j(d, function(b, a) {
                            B[a] && B[a](O, b)
                        })
                    }
                    e.Wb(t - l, p - l)
                }
                t = p;
                a.j(u, function(b, c) {
                    var a = w < k ? u[u.length - c - 1] : b;
                    a.T(w, G)
                });
                var P = k,
                    N = w;
                k = n;
                E = c;
                e.Gb(P, N)
            }
        }

        function F(a, c) {
            c && a.fd(i, 1);
            i = b.max(i, a.xb());
            u.push(a)
        }

        function H() {
            if (r) {
                var d = a.N(),
                    e = b.min(d - A, 80),
                    c = k + e * p;
                A = d;
                if (c * p >= o * p) c = o;
                w(c);
                if (!y && c * p >= o * p) J(D);
                else a.r(H, f.V)
            }
        }

        function v(d, f, g) {
            if (!r) {
                r = c;
                y = g;
                D = f;
                d = b.max(d, j);
                d = b.min(d, i);
                o = d;
                p = o < k ? -1 : 1;
                e.Kc();
                A = a.N();
                H()
            }
        }

        function J(a) {
            if (r) {
                y = r = D = g;
                e.sc();
                a && a()
            }
        }
        e.rc = function(a, b, c) {
            v(a ? k + a : i, b, c)
        };
        e.tc = function(b, a, c) {
            v(b, a, c)
        };
        e.cb = function() {
            J()
        };
        e.Ad = function(a) {
            v(a)
        };
        e.R = function() {
            return k
        };
        e.Gc = function() {
            return o
        };
        e.ub = function() {
            return t
        };
        e.T = w;
        e.Ic = function() {
            w(j, c)
        };
        e.Fb = function(a) {
            w(k + a)
        };
        e.Hc = function() {
            return r
        };
        e.Ld = function(a) {
            q = a
        };
        e.fd = N;
        e.Db = I;
        e.nc = function(a) {
            F(a, 0)
        };
        e.gc = function(a) {
            F(a, 1)
        };
        e.xb = function() {
            return i
        };
        e.Gb = a.qb;
        e.Kc = a.qb;
        e.sc = a.qb;
        e.Wb = a.qb;
        e.hc = a.N();
        f = a.w({
            V: 16
        }, f);
        q = f.wc;
        B = a.w({}, a.pd(), f.vc);
        j = l = n;
        i = n + m;
        var M = f.wb || {},
            L = f.m || {};
        C = a.w({
            J: a.Ac(f.d) && f.d || d.Pb
        }, f.d)
    };
    var t, l = {},
        u;
    new function() {
        var n = 0,
            f = 1,
            q = 2,
            p = 3,
            I = 1,
            H = 2,
            J = 4,
            G = 8,
            O = 256,
            P = 512,
            N = 1024,
            M = 2048,
            z = M + I,
            y = M + H,
            E = P + I,
            C = P + H,
            D = O + J,
            A = O + G,
            B = N + J,
            F = N + G;

        function S(a) {
            return (a & H) == H
        }

        function T(a) {
            return (a & J) == J
        }

        function v(b, a, c) {
            c.push(a);
            b[a] = b[a] || [];
            b[a].push(c)
        }
        l.md = function(e) {
            var m = e.l,
                o = e.k,
                t = e.B,
                l = e.lc,
                s = [],
                r = [],
                j = 0,
                a = 0,
                b = 0,
                g = m - 1,
                h = o - 1,
                i, d, k = 0;
            switch (t) {
                case z:
                    a = g;
                    b = 0;
                    d = [q, f, p, n];
                    break;
                case B:
                    a = 0;
                    b = h;
                    d = [n, p, f, q];
                    break;
                case E:
                    a = g;
                    b = h;
                    d = [p, f, q, n];
                    break;
                case D:
                    a = g;
                    b = h;
                    d = [f, p, n, q];
                    break;
                case y:
                    a = 0;
                    b = 0;
                    d = [q, n, p, f];
                    break;
                case A:
                    a = g;
                    b = 0;
                    d = [f, q, n, p];
                    break;
                case C:
                    a = 0;
                    b = h;
                    d = [p, n, q, f];
                    break;
                default:
                    a = 0;
                    b = 0;
                    d = [n, q, f, p]
            }
            j = 0;
            while (j < l) {
                i = b + "," + a;
                if (a >= 0 && a < m && b >= 0 && b < o && !r[i]) {
                    r[i] = c;
                    v(s, j++, [b, a])
                } else switch (d[k++ % d.length]) {
                    case n:
                        a--;
                        break;
                    case q:
                        b--;
                        break;
                    case f:
                        a++;
                        break;
                    case p:
                        b++
                }
                switch (d[k % d.length]) {
                    case n:
                        a++;
                        break;
                    case q:
                        b++;
                        break;
                    case f:
                        a--;
                        break;
                    case p:
                        b--
                }
            }
            return s
        };
        l.sd = function(d) {
            var l = d.l,
                m = d.k,
                r = d.B,
                k = d.lc,
                i = [],
                j = 0,
                a = 0,
                b = 0,
                e = l - 1,
                g = m - 1,
                o, c, h = 0;
            switch (r) {
                case z:
                    a = e;
                    b = 0;
                    c = [q, f, p, f];
                    break;
                case B:
                    a = 0;
                    b = g;
                    c = [n, p, f, p];
                    break;
                case E:
                    a = e;
                    b = g;
                    c = [p, f, q, f];
                    break;
                case D:
                    a = e;
                    b = g;
                    c = [f, p, n, p];
                    break;
                case y:
                    a = 0;
                    b = 0;
                    c = [q, n, p, n];
                    break;
                case A:
                    a = e;
                    b = 0;
                    c = [f, q, n, q];
                    break;
                case C:
                    a = 0;
                    b = g;
                    c = [p, n, q, n];
                    break;
                default:
                    a = 0;
                    b = 0;
                    c = [n, q, f, q]
            }
            j = 0;
            while (j < k) {
                o = b + "," + a;
                if (a >= 0 && a < l && b >= 0 && b < m && typeof i[o] == "undefined") {
                    v(i, j++, [b, a]);
                    switch (c[h % c.length]) {
                        case n:
                            a++;
                            break;
                        case q:
                            b++;
                            break;
                        case f:
                            a--;
                            break;
                        case p:
                            b--
                    }
                } else {
                    switch (c[h++ % c.length]) {
                        case n:
                            a--;
                            break;
                        case q:
                            b--;
                            break;
                        case f:
                            a++;
                            break;
                        case p:
                            b++
                    }
                    switch (c[h++ % c.length]) {
                        case n:
                            a++;
                            break;
                        case q:
                            b++;
                            break;
                        case f:
                            a--;
                            break;
                        case p:
                            b--
                    }
                }
            }
            return i
        };
        l.qd = function(h) {
            var l = h.l,
                m = h.k,
                e = h.B,
                k = h.lc,
                i = [],
                j = 0,
                c = 0,
                d = 0,
                f = l - 1,
                g = m - 1,
                o = k - 1;
            switch (e) {
                case z:
                case C:
                case E:
                case y:
                    var a = 0,
                        b = 0;
                    break;
                case A:
                case B:
                case D:
                case F:
                    var a = f,
                        b = 0;
                    break;
                default:
                    e = F;
                    var a = f,
                        b = 0
            }
            c = a;
            d = b;
            while (j < k) {
                if (T(e) || S(e)) v(i, o - j++, [d, c]);
                else v(i, j++, [d, c]);
                switch (e) {
                    case z:
                    case C:
                        c--;
                        d++;
                        break;
                    case E:
                    case y:
                        c++;
                        d--;
                        break;
                    case A:
                    case B:
                        c--;
                        d--;
                        break;
                    case F:
                    case D:
                    default:
                        c++;
                        d++
                }
                if (c < 0 || d < 0 || c > f || d > g) {
                    switch (e) {
                        case z:
                        case C:
                            a++;
                            break;
                        case A:
                        case B:
                        case E:
                        case y:
                            b++;
                            break;
                        case F:
                        case D:
                        default:
                            a--
                    }
                    if (a < 0 || b < 0 || a > f || b > g) {
                        switch (e) {
                            case z:
                            case C:
                                a = f;
                                b++;
                                break;
                            case E:
                            case y:
                                b = g;
                                a++;
                                break;
                            case A:
                            case B:
                                b = g;
                                a--;
                                break;
                            case F:
                            case D:
                            default:
                                a = 0;
                                b++
                        }
                        if (b > g) b = g;
                        else if (b < 0) b = 0;
                        else if (a > f) a = f;
                        else if (a < 0) a = 0
                    }
                    d = b;
                    c = a
                }
            }
            return i
        };
        l.ld = function(d) {
            for (var e = [], a, c = 0; c < d.k; c++)
                for (a = 0; a < d.l; a++) v(e, b.ceil(1e5 * b.random()) % 13, [c, a]);
            return e
        };

        function Q(a) {
            var b = a.zb(a);
            return a.qc ? b.reverse() : b
        }

        function K(h, f) {
            var e = {
                V: f,
                e: 1,
                r: 0,
                l: 1,
                k: 1,
                a: 0,
                p: 0,
                h: 0,
                Fb: g,
                n: g,
                qc: g,
                zb: l.ld,
                B: F,
                o: {
                    v: 0,
                    u: 0
                },
                d: d.Pb,
                wb: {},
                Ib: [],
                m: {}
            };
            a.w(e, h);
            e.lc = e.l * e.k;
            if (a.Ac(e.d)) e.d = {
                J: e.d
            };
            e.id = b.ceil(e.e / e.V);
            e.gd = R(e);
            e.zd = function(b, a) {
                b /= e.l;
                a /= e.k;
                var f = b + "x" + a;
                if (!e.Ib[f]) {
                    e.Ib[f] = {
                        Y: b,
                        W: a
                    };
                    for (var c = 0; c < e.l; c++)
                        for (var d = 0; d < e.k; d++) e.Ib[f][d + "," + c] = {
                            b: d * a,
                            s: c * b + b,
                            t: d * a + a,
                            c: c * b
                        }
                }
                return e.Ib[f]
            };
            if (e.Ab) {
                e.Ab = K(e.Ab, f);
                e.n = c
            }
            return e
        }

        function R(e) {
            var c = e.d;
            if (!c.J) c.J = d.Pb;
            var f = e.id,
                g = c.hb;
            if (!g) {
                var h = a.w({}, e.d, e.wb);
                g = c.hb = {};
                a.j(h, function(n, l) {
                    var d = c[l] || c.J,
                        j = e.wb[l] || 1;
                    if (!a.Ed(d.hb)) d.hb = [];
                    var h = d.hb[f] = d.hb[f] || [];
                    if (!h[j]) {
                        h[j] = [0];
                        for (var k = 1; k <= f; k++) {
                            var i = k / f * j,
                                m = b.floor(i);
                            if (i != m) i -= m;
                            h[j][k] = d(i)
                        }
                    }
                    g[l] = h
                })
            }
            return g
        }

        function L(D, j, d, y, o, l) {
            var B = this,
                v, w = {},
                n = {},
                m = [],
                f, e, t, q = d.o.v || 0,
                r = d.o.u || 0,
                i = d.zd(o, l),
                p = Q(d),
                E = p.length - 1,
                u = d.e + d.r * E,
                z = y + u,
                k = d.n,
                A;
            z += a.U() ? 260 : 50;
            B.zc = z;
            B.Hb = function(c) {
                c -= y;
                var e = c < u;
                if (e || A) {
                    A = e;
                    if (!k) c = u - c;
                    var f = b.ceil(c / d.V);
                    a.j(n, function(c, e) {
                        var d = b.max(f, c.Fd);
                        d = b.min(d, c.length - 1);
                        if (c.Cc != d) {
                            if (!c.Cc && !k) a.C(m[e]);
                            else d == c.mf && k && a.F(m[e]);
                            c.Cc = d;
                            a.od(m[e], c[d])
                        }
                    })
                }
            };

            function x(b) {
                a.Oe(b);
                var c = a.pb(b);
                a.j(c, function(a) {
                    x(a)
                })
            }
            j = a.M(j, c);
            x(j);
            if (a.db()) {
                var F = !j["no-image"],
                    C = a.nd(j, h, c);
                a.j(C, function(b) {
                    (F || b["jssor-slider"]) && a.gb(b, a.gb(b), c)
                })
            }
            a.j(p, function(h, j) {
                a.j(h, function(L) {
                    var P = L[0],
                        O = L[1],
                        y = P + "," + O,
                        p = g,
                        u = g,
                        z = g;
                    if (q && O % 2) {
                        if (s.Mc(q)) p = !p;
                        if (s.Wc(q)) u = !u;
                        if (q & 16) z = !z
                    }
                    if (r && P % 2) {
                        if (s.Mc(r)) p = !p;
                        if (s.Wc(r)) u = !u;
                        if (r & 16) z = !z
                    }
                    d.b = d.b || d.h & 4;
                    d.t = d.t || d.h & 8;
                    d.c = d.c || d.h & 1;
                    d.s = d.s || d.h & 2;
                    var F = u ? d.t : d.b,
                        C = u ? d.b : d.t,
                        E = p ? d.s : d.c,
                        D = p ? d.c : d.s;
                    d.h = F || C || E || D;
                    t = {};
                    e = {
                        b: 0,
                        c: 0,
                        a: 1,
                        Y: o,
                        W: l
                    };
                    f = a.w({}, e);
                    v = a.w({}, i[y]);
                    if (d.a) e.a = 2 - d.a;
                    if (d.ab) {
                        e.ab = d.ab;
                        f.ab = 0
                    }
                    var N = d.l * d.k > 1 || d.h;
                    if (d.p || d.A) {
                        var M = c;
                        if (a.Jb() && a.bf() < 9)
                            if (d.l * d.k > 1) M = g;
                            else N = g;
                        if (M) {
                            e.p = d.p ? d.p - 1 : 1;
                            f.p = 1;
                            if (a.db() || a.dc()) e.p = b.min(e.p, 2);
                            var J = d.A;
                            if (J == c) J = 1;
                            e.A = J * 360 * (z ? -1 : 1);
                            f.A = 0
                        }
                    }
                    if (N) {
                        if (d.h) {
                            var x = d.nf || 1,
                                m = v.D = {};
                            if (F && C) {
                                m.b = i.W / 2 * x;
                                m.t = -m.b
                            } else if (F) m.t = -i.W * x;
                            else if (C) m.b = i.W * x;
                            if (E && D) {
                                m.c = i.Y / 2 * x;
                                m.s = -m.c
                            } else if (E) m.s = -i.Y * x;
                            else if (D) m.c = i.Y * x
                        }
                        t.h = v;
                        f.h = i[y]
                    }
                    var Q = p ? 1 : -1,
                        R = u ? 1 : -1;
                    if (d.x) e.c += o * d.x * Q;
                    if (d.y) e.b += l * d.y * R;
                    a.j(e, function(b, c) {
                        if (a.fc(b))
                            if (b != f[c]) t[c] = b - f[c]
                    });
                    w[y] = k ? f : e;
                    var K = b.round(j * d.r / d.V);
                    n[y] = new Array(K);
                    n[y].Fd = K;
                    for (var B = d.id, I = 0; I <= B; I++) {
                        var h = {};
                        a.j(t, function(g, c) {
                            var m = d.gd[c] || d.gd.J,
                                l = m[d.wb[c] || 1],
                                k = d.m[c] || [0, 1],
                                e = (I / B - k[0]) / k[1] * B;
                            e = b.round(b.min(B, b.max(e, 0)));
                            var j = l[e];
                            if (a.fc(g)) h[c] = f[c] + g * j;
                            else {
                                var i = h[c] = a.w({}, f[c]);
                                i.D = [];
                                a.j(g.D, function(c, b) {
                                    var a = c * j;
                                    i.D[b] = a;
                                    i[b] += a
                                })
                            }
                        });
                        if (f.p) h.Lb = {
                            A: h.A || 0,
                            G: h.p,
                            ob: o,
                            sb: l
                        };
                        if (h.h && d.Fb) {
                            var A = h.h.D,
                                H = (A.b || 0) + (A.t || 0),
                                G = (A.c || 0) + (A.s || 0);
                            h.c = (h.c || 0) + G;
                            h.b = (h.b || 0) + H;
                            h.h.c -= G;
                            h.h.s -= G;
                            h.h.b -= H;
                            h.h.t -= H
                        }
                        h.ab = h.ab || 1;
                        n[y].push(h)
                    }
                })
            });
            p.reverse();
            a.j(p, function(b) {
                a.j(b, function(d) {
                    var g = d[0],
                        f = d[1],
                        e = g + "," + f,
                        b = j;
                    if (f || g) b = a.M(j, c);
                    a.E(b, w[e]);
                    a.fb(b, "hidden");
                    a.I(b, "absolute");
                    D.ze(b);
                    m[e] = b;
                    a.C(b, k)
                })
            })
        }
        u = function(g, k, i, l, p) {
            var d = this,
                n, e, c, s = 0,
                r = l.Ae,
                j, f = 16;

            function q() {
                var a = this,
                    b = 0;
                m.call(a, 0, n);
                a.Gb = function(d, a) {
                    if (a - b > f) {
                        b = a;
                        c && c.Hb(a);
                        e && e.Hb(a)
                    }
                };
                a.xc = j
            }
            d.Ne = function(f) {
                var c = 0,
                    e = l.Tb,
                    d = e.length;
                if (r) {
                    if (d > f && (a.U() || a.We() || a.ed())) d -= d % f;
                    c = s++ % d
                } else c = b.floor(b.random() * d);
                e[c] && (e[c].bb = c);
                return e[c]
            };
            d.Ie = function(w, x, o, p, a) {
                j = a;
                a = K(a, f);
                var m = p.Bc,
                    l = o.Bc;
                m["no-image"] = !p.kc;
                l["no-image"] = !o.kc;
                var q = m,
                    r = l,
                    v = a,
                    h = a.Ab || K({}, f);
                if (!a.n) {
                    q = l;
                    r = m
                }
                var s = h.Db || 0;
                e = new L(g, r, h, b.max(s - h.V, 0), k, i);
                c = new L(g, q, v, b.max(h.V - s, 0), k, i);
                e.Hb(0);
                c.Hb(0);
                n = b.max(e.zc, c.zc);
                d.bb = w
            };
            d.rb = function() {
                g.rb();
                e = h;
                c = h
            };
            d.Le = function() {
                var a = h;
                if (c) a = new q;
                return a
            };
            if (a.db() || a.dc() || p && a.ic < 537) f = 32;
            o.call(d);
            m.call(d, -1e7, 1e7)
        };

        function e(n, gc) {
            var f = this;

            function Bc() {
                var a = this;
                m.call(a, -1e8, 2e8);
                a.Me = function() {
                    var c = a.ub(),
                        d = b.floor(c),
                        f = s(d),
                        e = c - b.floor(c);
                    return {
                        bb: f,
                        Pe: d,
                        yb: e
                    }
                };
                a.Gb = function(d, a) {
                    var g = b.floor(a);
                    if (g != a && a > d) g++;
                    Tb(g, c);
                    f.q(e.Ee, s(a), s(d), a, d)
                }
            }

            function Ac() {
                var b = this;
                m.call(b, 0, 0, {
                    wc: q
                });
                a.j(D, function(a) {
                    M & 1 && a.Ld(q);
                    b.gc(a);
                    a.Db(ib / ac)
                })
            }

            function zc() {
                var a = this,
                    b = Sb.Eb;
                m.call(a, -1, 2, {
                    d: d.g,
                    vc: {
                        yb: Yb
                    },
                    wc: q
                }, b, {
                    yb: 1
                }, {
                    yb: -1
                });
                a.bc = b
            }

            function oc(r, q) {
                var d = this,
                    k, n, i, o, j;
                m.call(d, -1e8, 2e8);
                d.Kc = function() {
                    T = c;
                    X = h;
                    f.q(e.Ce, s(y.R()), y.R())
                };
                d.sc = function() {
                    T = g;
                    o = g;
                    var a = y.Me();
                    f.q(e.De, s(y.R()), y.R());
                    !a.yb && Dc(a.Pe, p)
                };
                d.Gb = function(f, e) {
                    var d;
                    if (o) d = j;
                    else {
                        d = n;
                        if (i) {
                            var c = e / i;
                            if (a.U() || a.ed()) {
                                b.round(c * 16 / i) / 16 * i;
                                c = parseFloat(c.toFixed(4))
                            }
                            d = l.df(c) * (n - k) + k
                        }
                    }
                    y.T(d)
                };
                d.Bb = function(a, c, b, e) {
                    k = a;
                    n = c;
                    i = b;
                    y.T(a);
                    d.T(0);
                    d.tc(b, e)
                };
                d.gf = function(a) {
                    o = c;
                    j = a;
                    d.rc(a, h, c)
                };
                d.ef = function(a) {
                    j = a
                };
                y = new Bc;
                y.nc(r);
                y.nc(q)
            }

            function pc() {
                var c = this,
                    b = Xb();
                a.K(b, 0);
                c.Eb = b;
                c.ze = function(c) {
                    a.P(b, c);
                    a.C(b)
                };
                c.rb = function() {
                    a.F(b);
                    a.Qe(b)
                }
            }

            function yc(r, n) {
                var d = this,
                    v, x, H, y, i, A = [],
                    R, t, T, G, P, F, j, w, k;
                m.call(d, -u, u + 1, {});

                function E(a) {
                    x && x.Yb();
                    v && v.Yb();
                    S(r, a);
                    F = c;
                    v = new I.O(r, I, 1);
                    x = new I.O(r, I);
                    x.Ic();
                    v.Ic()
                }

                function Z() {
                    v.hc < I.hc && E()
                }

                function M(o, q, n) {
                    if (!G) {
                        G = c;
                        if (i && n) {
                            var h = n.width,
                                b = n.height,
                                m = h,
                                k = b;
                            if (h && b && l.ib) {
                                if (l.ib & 3 && (!(l.ib & 4) || h > L || b > K)) {
                                    var j = g,
                                        p = L / K * b / h;
                                    if (l.ib & 1) j = p > 1;
                                    else if (l.ib & 2) j = p < 1;
                                    m = j ? h * K / b : L;
                                    k = j ? K : b * L / h
                                }
                                a.H(i, m);
                                a.L(i, k);
                                a.nb(i, (K - k) / 2);
                                a.tb(i, (L - m) / 2)
                            }
                            a.I(i, "absolute");
                            f.q(e.Ve, dc)
                        }
                    }
                    a.F(q);
                    o && o(d)
                }

                function Y(b, c, e, f) {
                    if (f == X && p == n && U)
                        if (!Cc) {
                            var a = s(b);
                            B.Ie(a, n, c, d, e);
                            c.Ue();
                            cb.fd(a, 1);
                            cb.T(a);
                            z.Bb(b, b, 0)
                        }
                }

                function ab(b) {
                    if (b == X && p == n) {
                        if (!j) {
                            var a = h;
                            if (B)
                                if (B.bb == n) a = B.Le();
                                else B.rb();
                            Z();
                            j = new wc(n, a, d.ff(), d.Zd());
                            j.Qc(k)
                        }!j.Hc() && j.Ob()
                    }
                }

                function Q(e, c) {
                    if (e == n) {
                        if (e != c) D[c] && D[c].ae();
                        else j && j.Yd();
                        k && k.Tc();
                        var i = X = a.N();
                        d.lb(a.X(h, ab, i))
                    } else {
                        var g = b.abs(n - e),
                            f = u + l.Wd;
                        (!P || g <= f || q - g <= f) && d.lb()
                    }
                }

                function bb() {
                    if (p == n && j) {
                        j.cb();
                        k && k.Xd();
                        k && k.ee();
                        j.Nc()
                    }
                }

                function eb() {
                    p == n && j && j.cb()
                }

                function O(b) {
                    if (W) a.S(b);
                    else f.q(e.fe, n, b)
                }

                function N() {
                    k = w.pInstance;
                    j && j.Qc(k)
                }
                d.lb = function(d, b) {
                    b = b || y;
                    if (A.length && !G) {
                        a.C(b);
                        if (!T) {
                            T = c;
                            f.q(e.de);
                            a.j(A, function(b) {
                                if (!b.src) {
                                    b.src = a.Z(b, "src2");
                                    a.eb(b, b["display-origin"])
                                }
                            })
                        }
                        a.Dd(A, i, a.X(h, M, d, b))
                    } else M(d, b)
                };
                d.be = function() {
                    if (B) {
                        var b = B.Ne(q);
                        if (b) {
                            var e = X = a.N(),
                                c = n + Wb,
                                d = D[s(c)];
                            return d.lb(a.X(h, Y, c, d, b, e), y)
                        }
                    }
                    db(p + l.ce * Wb)
                };
                d.mc = function() {
                    Q(n, n)
                };
                d.ae = function() {
                    k && k.Xd();
                    k && k.ee();
                    d.Vc();
                    j && j.Qd();
                    j = h;
                    E()
                };
                d.Ue = function() {
                    a.F(r)
                };
                d.Vc = function() {
                    a.C(r)
                };
                d.Od = function() {
                    k && k.Tc()
                };

                function S(b, e, d) {
                    if (b["jssor-slider"]) return;
                    d = d || 0;
                    if (!F) {
                        if (b.tagName == "IMG") {
                            A.push(b);
                            if (!b.src) {
                                P = c;
                                b["display-origin"] = a.eb(b);
                                a.F(b)
                            }
                        }
                        a.db() && a.K(b, (a.K(b) || 0) + 1);
                        if (l.Md && a.ic() > 0)(!J || a.ic() < 534 || !gb) && a.He(b)
                    }
                    var f = a.pb(b);
                    a.j(f, function(f) {
                        var j = a.Z(f, "u");
                        if (j == "player" && !w) {
                            w = f;
                            if (w.pInstance) N();
                            else a.z(w, "dataavailable", N)
                        }
                        if (j == "caption") {
                            if (!a.Jb() && !e) {
                                var h = a.M(f, c);
                                a.Ub(b, h, f);
                                a.jd(b, f);
                                f = h;
                                e = c
                            }
                        } else if (!F && !d && !i && a.Z(f, "u") == "image") {
                            i = f;
                            if (i) {
                                if (i.tagName == "A") {
                                    R = i;
                                    a.E(R, V);
                                    t = a.M(i, g);
                                    a.z(t, "click", O);
                                    a.E(t, V);
                                    a.eb(t, "block");
                                    a.gb(t, 0);
                                    a.ec(t, "backgroundColor", "#000");
                                    i = a.rd(i, "IMG")
                                }
                                i.border = 0;
                                a.E(i, V)
                            }
                        }
                        S(f, e, d + 1)
                    })
                }
                d.Wb = function(c, b) {
                    var a = u - b;
                    Yb(H, a)
                };
                d.ff = function() {
                    return v
                };
                d.Zd = function() {
                    return x
                };
                d.bb = n;
                o.call(d);
                var C = a.Q(r, "thumb");
                if (C) {
                    a.M(C, c);
                    a.Kd(C, "id");
                    a.F(C)
                }
                a.C(r);
                y = a.M(fb, c);
                a.K(y, 1e3);
                a.z(r, "click", O);
                E(c);
                d.kc = i;
                d.Uc = t;
                d.Bc = r;
                d.bc = H = r;
                a.P(H, y);
                f.vb(203, Q);
                f.vb(28, eb);
                f.vb(24, bb)
            }

            function wc(j, r, v, u) {
                var b = this,
                    n = 0,
                    x = 0,
                    o, i, d, h, k, s, w, t, q = D[j];
                m.call(b, 0, 0);

                function y() {
                    a.td(P);
                    ec && k && q.Uc && a.P(P, q.Uc);
                    a.C(P, k || !q.kc)
                }

                function z() {
                    if (s) {
                        s = g;
                        f.q(e.Nd, j, d, n, i, d, h);
                        b.T(i)
                    }
                    b.Ob()
                }

                function A(a) {
                    t = a;
                    b.cb();
                    b.Ob()
                }
                b.Ob = function() {
                    var a = b.ub();
                    if (!C && !T && !t && p == j) {
                        if (!a) {
                            if (o && !k) {
                                k = c;
                                b.Nc(c);
                                f.q(e.Vd, j, n, x, o, h)
                            }
                            y()
                        }
                        var g, m = e.Sc;
                        if (a != h)
                            if (a == d) g = h;
                            else if (a == i) g = d;
                        else if (!a) g = i;
                        else if (a > d) {
                            s = c;
                            g = d;
                            m = e.Td
                        } else g = b.Gc();
                        f.q(m, j, a, n, i, d, h);
                        var l = U && (!Q || G);
                        if (a == h) l && q.be();
                        else(l || a != d) && b.tc(g, z)
                    }
                };
                b.Yd = function() {
                    d == h && d == b.ub() && b.T(i)
                };
                b.Qd = function() {
                    B && B.bb == j && B.rb();
                    var a = b.ub();
                    a < h && f.q(e.Sc, j, -a - 1, n, i, d, h)
                };
                b.Nc = function(b) {
                    r && a.fb(kb, b && r.xc.i ? "" : "hidden")
                };
                b.Wb = function(b, a) {
                    if (k && a >= o) {
                        k = g;
                        y();
                        q.Vc();
                        B.rb();
                        f.q(e.Rd, j, n, x, o, h)
                    }
                    f.q(e.Sd, j, a, n, i, d, h)
                };
                b.Qc = function(a) {
                    if (a && !w) {
                        w = a;
                        a.vb($JssorPlayer$.Id, A)
                    }
                };
                r && b.gc(r);
                o = b.xb();
                b.xb();
                b.gc(v);
                i = v.xb();
                d = i + l.Xc;
                u.Db(d);
                b.nc(u);
                h = b.xb()
            }

            function Yb(e, g) {
                var f = v > 0 ? v : jb,
                    c = Bb * g * (f & 1),
                    d = Cb * g * (f >> 1 & 1);
                if (a.U()) {
                    c = c.toFixed(3);
                    d = d.toFixed(3)
                } else {
                    c = b.round(c);
                    d = b.round(d)
                } if (a.Jb() && a.jb() >= 10 && a.jb() < 11) e.style.msTransform = "translate(" + c + "px, " + d + "px)";
                else if (a.U() && a.jb() >= 30 && a.jb() < 34) {
                    e.style.WebkitTransition = "transform 0s";
                    e.style.WebkitTransform = "translate3d(" + c + "px, " + d + "px, 0px) perspective(2000px)"
                } else {
                    a.tb(e, c);
                    a.nb(e, d)
                }
            }

            function uc(c) {
                var b = a.Fc(c).tagName;
                !N && b != "INPUT" && b != "TEXTAREA" && sc() && tc(c)
            }

            function Ib() {
                rb = T;
                Lb = z.Gc();
                E = y.R();
                if (C || !G && Q & 12) {
                    z.cb();
                    f.q(e.ge)
                }
            }

            function fc(e) {
                if (!C && (G || !(Q & 12)) && !z.Hc()) {
                    var c = y.R(),
                        a = b.ceil(E);
                    if (e && b.abs(F) >= l.Lc) {
                        a = b.ceil(c);
                        a += hb
                    }
                    if (!(M & 1)) a = b.min(q - u, b.max(a, 0));
                    var d = b.abs(a - c);
                    d = 1 - b.pow(1 - d, 5);
                    if (!W && rb) z.Ad(Lb);
                    else if (c == a) {
                        ub.Od();
                        ub.mc()
                    } else z.Bb(c, a, d * Ub)
                }
            }

            function tc(b) {
                C = c;
                Ab = g;
                X = h;
                a.z(i, pb, bc);
                a.N();
                W = 0;
                Ib();
                if (!rb) v = 0;
                if (J) {
                    var j = b.touches[0];
                    vb = j.clientX;
                    wb = j.clientY
                } else {
                    var d = a.Ec(b);
                    vb = d.x;
                    wb = d.y;
                    a.S(b)
                }
                F = 0;
                eb = 0;
                hb = 0;
                f.q(e.qe, s(E), E, b)
            }

            function bc(e) {
                if (C && (!a.db() || e.button)) {
                    var f;
                    if (J) {
                        var m = e.touches;
                        if (m && m.length > 0) f = new k(m[0].clientX, m[0].clientY)
                    } else f = a.Ec(e); if (f) {
                        var j = f.x - vb,
                            l = f.y - wb;
                        if (b.floor(E) != E) v = v || jb & N;
                        if ((j || l) && !v) {
                            if (N == 3)
                                if (b.abs(l) > b.abs(j)) v = 2;
                                else v = 1;
                            else v = N; if (J && v == 1 && b.abs(l) - b.abs(j) > 3) Ab = c
                        }
                        if (v) {
                            var d = l,
                                i = Cb;
                            if (v == 1) {
                                d = j;
                                i = Bb
                            }
                            if (!(M & 1)) {
                                if (d > 0) {
                                    var g = i * p,
                                        h = d - g;
                                    if (h > 0) d = g + b.sqrt(h) * 5
                                }
                                if (d < 0) {
                                    var g = i * (q - u - p),
                                        h = -d - g;
                                    if (h > 0) d = -g - b.sqrt(h) * 5
                                }
                            }
                            if (F - eb < -2) hb = 0;
                            else if (F - eb > 2) hb = -1;
                            eb = F;
                            F = d;
                            tb = E - F / i / (ob || 1);
                            if (F && v && !Ab) {
                                a.S(e);
                                if (!T) z.gf(tb);
                                else z.ef(tb)
                            } else a.db() && a.S(e)
                        }
                    }
                } else Fb(e)
            }

            function Fb(d) {
                qc();
                if (C) {
                    C = g;
                    a.N();
                    a.Ke(i, pb, bc);
                    W = F;
                    W && a.S(d);
                    z.cb();
                    var b = y.R();
                    f.q(e.re, s(b), b, s(E), E, d);
                    fc(c);
                    Ib()
                }
            }

            function nc(a) {
                D[p];
                p = s(a);
                ub = D[p];
                Tb(a);
                return p
            }

            function Dc(a, b) {
                v = 0;
                nc(a);
                f.q(e.pe, s(a), b)
            }

            function Tb(b, c) {
                yb = b;
                a.j(S, function(a) {
                    a.jc(s(b), b, c)
                })
            }

            function sc() {
                var b = e.Pc || 0,
                    a = R;
                if (J) a & 1 && (a &= 1);
                e.Pc |= a;
                return N = a & ~b
            }

            function qc() {
                if (N) {
                    e.Pc &= ~R;
                    N = 0
                }
            }

            function Xb() {
                var b = a.Mb();
                a.E(b, V);
                a.I(b, "absolute");
                return b
            }

            function s(a) {
                return (a % q + q) % q
            }

            function kc(a, c) {
                if (c)
                    if (!M) {
                        a = b.min(b.max(a + yb, 0), q - u);
                        c = g
                    } else if (M & 2) {
                    a = s(a + yb);
                    c = g
                }
                db(a, l.Zb, c)
            }

            function zb() {
                a.j(S, function(a) {
                    a.Vb(a.Kb.of > G)
                })
            }

            function ic() {
                if (!G) {
                    G = 1;
                    zb();
                    if (!C) {
                        Q & 12 && fc();
                        Q & 3 && D[p].mc()
                    }
                }
            }

            function hc() {
                if (G) {
                    G = 0;
                    zb();
                    C || !(Q & 12) || Ib()
                }
            }

            function jc() {
                V = {
                    Y: L,
                    W: K,
                    b: 0,
                    c: 0
                };
                a.j(Z, function(b) {
                    a.E(b, V);
                    a.I(b, "absolute");
                    a.fb(b, "hidden");
                    a.F(b)
                });
                a.E(fb, V)
            }

            function mb(b, a) {
                db(b, a, c)
            }

            function db(h, f, k) {
                if (Qb && (!C || l.dd)) {
                    T = c;
                    C = g;
                    z.cb();
                    if (a.cd(f)) f = Ub;
                    var e = Gb.ub(),
                        d = h;
                    if (k) {
                        d = e + h;
                        if (h > 0) d = b.ceil(d);
                        else d = b.floor(d)
                    }
                    if (!(M & 1)) {
                        d = s(d);
                        d = b.max(0, b.min(d, q - u))
                    }
                    var j = (d - e) % q;
                    d = e + j;
                    var i = e == d ? 0 : f * b.abs(j);
                    i = b.min(i, f * u * 1.5);
                    z.Bb(e, d, i || 1)
                }
            }
            f.ne = function() {
                mb(1)
            };
            f.rc = function() {
                if (!U) {
                    U = c;
                    D[p] && D[p].mc()
                }
            };
            f.oe = function(b) {
                a.cc(b);
                l.Zc.Tb = b
            };
            f.we = function() {
                return a.H(t || n)
            };
            f.ue = function(c) {
                if (!t) {
                    var b = a.Mb(i);
                    a.Sb(b, a.Sb(n));
                    a.wd(b, a.vd(n));
                    a.I(b, "relative");
                    a.nb(b, 0);
                    a.tb(b, 0);
                    a.fb(b, "visible");
                    t = a.Mb(i);
                    a.I(t, "absolute");
                    a.nb(t, 0);
                    a.tb(t, 0);
                    a.H(t, a.H(n));
                    a.L(t, a.L(n));
                    a.xe(t, "0 0");
                    a.P(t, b);
                    var e = a.pb(n);
                    a.P(n, t);
                    a.ec(n, "backgroundImage", "");
                    var d = {
                        navigator: ab && ab.G == g,
                        arrowleft: O && O.G == g,
                        arrowright: O && O.G == g,
                        thumbnavigator: H && H.G == g,
                        thumbwrapper: H && H.G == g
                    };
                    a.j(e, function(c) {
                        a.P(d[a.Z(c, "u")] ? n : b, c)
                    });
                    a.C(b);
                    a.C(t)
                }
                ob = c / a.H(t);
                a.Be(t, ob);
                a.H(n, c);
                a.L(n, ob * a.L(t));
                a.j(S, function(a) {
                    a.oc()
                })
            };
            o.call(this);
            f.Eb = n = a.kb(n);
            var l = a.w({
                    ib: 0,
                    Wd: 1,
                    pc: 0,
                    Qb: g,
                    se: 1,
                    Md: c,
                    dd: c,
                    ce: 1,
                    Xc: 3e3,
                    Rb: 1,
                    Zb: 500,
                    df: d.he,
                    Lc: 20,
                    Rc: 0,
                    kd: 1,
                    te: 0,
                    ke: 1,
                    Xb: 1,
                    ac: 1
                }, gc),
                jb = l.Xb & 3,
                Wb = (l.Xb & 4) / -4 || 1,
                bb = l.Zc,
                I = a.w({
                    O: x
                }, l.pf);
            a.cc(I.ve);
            var ab = l.lf,
                O = l.jf,
                H = l.kf,
                Y = l.ke,
                t, A = a.Q(n, "slides", h, Y),
                fb = a.Q(n, "loading", h, Y) || a.Mb(i),
                Kb = a.Q(n, "navigator", h, Y),
                cc = a.Q(n, "arrowleft", h, Y),
                Zb = a.Q(n, "arrowright", h, Y),
                Jb = a.Q(n, "thumbnavigator", h, Y),
                mc = a.H(A),
                lc = a.L(A),
                V, Z = [],
                vc = a.pb(A);
            a.j(vc, function(b) {
                b.tagName == "DIV" && !a.Z(b, "u") && Z.push(b)
            });
            var p = -1,
                yb, ub, q = Z.length,
                L = l.le || mc,
                K = l.je || lc,
                Vb = l.Rc,
                Bb = L + Vb,
                Cb = K + Vb,
                ac = jb & 1 ? Bb : Cb,
                u = b.min(l.kd, q),
                kb, v, N, Ab, J, S = [],
                Pb, Rb, Ob, ec, Cc, U, Q = l.Rb,
                Ub = l.Zb,
                sb, gb, ib, Qb = u < q,
                M = Qb ? l.se : 0,
                R, W, G = 1,
                T, C, X, vb = 0,
                wb = 0,
                F, eb, hb, Gb, y, cb, z, Sb = new pc,
                ob;
            U = l.Qb;
            f.Kb = gc;
            jc();
            n["jssor-slider"] = c;
            a.K(A, a.K(A) || 0);
            a.I(A, "absolute");
            kb = a.M(A);
            a.Ub(a.ud(A), kb, A);
            if (bb) {
                ec = bb.ie;
                sb = bb.O;
                a.cc(bb.Tb);
                gb = u == 1 && q > 1 && sb && (!a.Jb() || a.jb() >= 8)
            }
            ib = gb || u >= q || !(M & 1) ? 0 : l.te;
            R = (u > 1 || ib ? jb : -1) & l.ac;
            var xb = A,
                D = [],
                B, P, Eb = "mousedown",
                pb = "mousemove",
                Hb = "mouseup",
                nb, E, rb, Lb, tb;
            if (j.navigator.msPointerEnabled) {
                Eb = "MSPointerDown";
                pb = "MSPointerMove";
                Hb = "MSPointerUp";
                nb = "MSPointerCancel";
                if (R) {
                    var Db = "none";
                    if (R == 1) Db = "pan-y";
                    else if (R == 2) Db = "pan-x";
                    a.Jd(xb.style, "-ms-touch-action", Db)
                }
            } else if ("ontouchstart" in j || "createTouch" in i) {
                J = c;
                Eb = "touchstart";
                pb = "touchmove";
                Hb = "touchend";
                nb = "touchcancel"
            }
            cb = new zc;
            if (gb) B = new sb(Sb, L, K, bb, J);
            a.P(kb, cb.bc);
            a.fb(A, "hidden");
            P = Xb();
            a.ec(P, "backgroundColor", "#000");
            a.gb(P, 0);
            a.Ub(xb, P, xb.firstChild);
            for (var qb = 0; qb < Z.length; qb++) {
                var xc = Z[qb],
                    dc = new yc(xc, qb);
                D.push(dc)
            }
            a.F(fb);
            Gb = new Ac;
            z = new oc(Gb, cb);
            if (R) {
                a.z(A, Eb, uc);
                a.z(i, Hb, Fb);
                nb && a.z(i, nb, Fb)
            }
            Q &= J ? 10 : 5;
            if (Kb && ab) {
                Pb = new ab.O(Kb, ab);
                S.push(Pb)
            }
            if (O && cc && Zb) {
                Rb = new O.O(cc, Zb, O);
                S.push(Rb)
            }
            if (Jb && H) {
                H.pc = l.pc;
                Ob = new H.O(Jb, H);
                S.push(Ob)
            }
            a.j(S, function(a) {
                a.Nb(q, D, fb);
                a.vb(r.me, kc)
            });
            f.ue(f.we());
            a.z(n, "mouseout", a.yc(ic, n));
            a.z(n, "mouseover", a.yc(hc, n));
            zb();
            l.hf && a.z(i, "keydown", function(a) {
                if (a.keyCode == w.Ud) mb(-1);
                else a.keyCode == w.Pd && mb(1)
            });
            var lb = l.pc;
            if (!(M & 1)) lb = b.max(0, b.min(lb, q - u));
            z.Bb(lb, lb, 0)
        }
        e.fe = 21;
        e.qe = 22;
        e.re = 23;
        e.Ce = 24;
        e.De = 25;
        e.de = 26;
        e.Ve = 27;
        e.ge = 28;
        e.Ee = 202;
        e.pe = 203;
        e.Vd = 206;
        e.Rd = 207;
        e.Sd = 208;
        e.Sc = 209;
        e.Td = 210;
        e.Nd = 211;
        t = e
    };
    var r = {
        me: 1
    };

    function x() {
        m.call(this, 0, 0);
        this.Yb = a.qb
    }
    var e = {},
        f = {},
        v = [];
    e.Fade = {
        e: 1200,
        a: 2
    };
    e["Fade in L"] = {
        e: 1200,
        x: .3,
        m: {
            c: [.3, .7]
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade in R"] = {
        e: 1200,
        x: -.3,
        m: {
            c: [.3, .7]
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade in T"] = {
        e: 1200,
        y: .3,
        m: {
            b: [.3, .7]
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade in B"] = {
        e: 1200,
        y: -.3,
        m: {
            b: [.3, .7]
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade in LR"] = {
        e: 1200,
        x: .3,
        l: 2,
        m: {
            c: [.3, .7]
        },
        o: {
            v: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade in LR Chess"] = {
        e: 1200,
        y: .3,
        l: 2,
        m: {
            b: [.3, .7]
        },
        o: {
            v: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade in TB"] = {
        e: 1200,
        y: .3,
        k: 2,
        m: {
            b: [.3, .7]
        },
        o: {
            u: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade in TB Chess"] = {
        e: 1200,
        x: .3,
        k: 2,
        m: {
            c: [.3, .7]
        },
        o: {
            u: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade in Corners"] = {
        e: 1200,
        x: .3,
        y: .3,
        l: 2,
        k: 2,
        m: {
            c: [.3, .7],
            b: [.3, .7]
        },
        o: {
            v: 3,
            u: 12
        },
        d: {
            c: d.f,
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade out L"] = {
        e: 1200,
        x: .3,
        n: c,
        d: {
            c: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade out R"] = {
        e: 1200,
        x: -.3,
        n: c,
        d: {
            c: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade out T"] = {
        e: 1200,
        y: .3,
        n: c,
        d: {
            b: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade out B"] = {
        e: 1200,
        y: -.3,
        n: c,
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade out LR"] = {
        e: 1200,
        x: .3,
        l: 2,
        n: c,
        o: {
            v: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade out LR Chess"] = {
        e: 1200,
        y: -.3,
        l: 2,
        n: c,
        o: {
            v: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade out TB"] = {
        e: 1200,
        y: .3,
        k: 2,
        n: c,
        o: {
            u: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade out TB Chess"] = {
        e: 1200,
        x: -.3,
        k: 2,
        n: c,
        o: {
            u: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade out Corners"] = {
        e: 1200,
        x: .3,
        y: .3,
        l: 2,
        k: 2,
        m: {
            c: [.3, .7],
            b: [.3, .7]
        },
        n: c,
        o: {
            v: 3,
            u: 12
        },
        d: {
            c: d.f,
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly in L"] = {
        e: 1200,
        x: .3,
        m: {
            c: [.3, .7]
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly in R"] = {
        e: 1200,
        x: -.3,
        m: {
            c: [.3, .7]
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly in T"] = {
        e: 1200,
        y: .3,
        m: {
            b: [.3, .7]
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly in B"] = {
        e: 1200,
        y: -.3,
        m: {
            b: [.3, .7]
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly in LR"] = {
        e: 1200,
        x: .3,
        l: 2,
        m: {
            c: [.3, .7]
        },
        o: {
            v: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly in LR Chess"] = {
        e: 1200,
        y: .3,
        l: 2,
        m: {
            b: [.3, .7]
        },
        o: {
            v: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly in TB"] = {
        e: 1200,
        y: .3,
        k: 2,
        m: {
            b: [.3, .7]
        },
        o: {
            u: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly in TB Chess"] = {
        e: 1200,
        x: .3,
        k: 2,
        m: {
            c: [.3, .7]
        },
        o: {
            u: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly in Corners"] = {
        e: 1200,
        x: .3,
        y: .3,
        l: 2,
        k: 2,
        m: {
            c: [.3, .7],
            b: [.3, .7]
        },
        o: {
            v: 3,
            u: 12
        },
        d: {
            c: d.f,
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly out L"] = {
        e: 1200,
        x: .3,
        n: c,
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly out R"] = {
        e: 1200,
        x: -.3,
        n: c,
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly out T"] = {
        e: 1200,
        y: .3,
        n: c,
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly out B"] = {
        e: 1200,
        y: -.3,
        n: c,
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly out LR"] = {
        e: 1200,
        x: .3,
        l: 2,
        n: c,
        o: {
            v: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Fly out LR Chess"] = {
        e: 1200,
        l: 2,
        n: c,
        Oc: 4,
        o: {
            v: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        Yc: .3,
        a: 2,
        i: c
    };
    e["Fade Fly out TB"] = {
        e: 1200,
        y: .3,
        k: 2,
        n: c,
        o: {
            u: 12
        },
        d: {
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c
    };
    e["Fade Fly out TB Chess"] = {
        e: 1200,
        k: 2,
        n: c,
        Oc: 1,
        o: {
            u: 3
        },
        d: {
            c: d.f,
            a: d.g
        },
        bd: .3,
        a: 2,
        i: c
    };
    e["Fade Fly out Corners"] = {
        e: 1200,
        x: .3,
        y: .3,
        l: 2,
        k: 2,
        m: {
            c: [.3, .7],
            b: [.3, .7]
        },
        n: c,
        o: {
            v: 3,
            u: 12
        },
        d: {
            c: d.f,
            b: d.f,
            a: d.g
        },
        a: 2,
        i: c,
        i: c
    };
    e["Fade Clip in H"] = {
        e: 1200,
        r: 20,
        h: 3,
        B: 260,
        d: {
            h: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade Clip in V"] = {
        e: 1200,
        r: 20,
        h: 12,
        B: 260,
        d: {
            h: d.f,
            a: d.g
        },
        a: 2
    };
    e["Fade Clip out H"] = {
        e: 1200,
        r: 20,
        h: 3,
        n: c,
        B: 260,
        d: {
            h: d.uc,
            a: d.g
        },
        a: 2
    };
    e["Fade Clip out V"] = {
        e: 1200,
        r: 20,
        h: 12,
        n: c,
        B: 260,
        d: {
            h: d.uc,
            a: d.g
        },
        a: 2
    };
    e["Fade Stairs"] = {
        e: 800,
        r: 30,
        l: 8,
        k: 4,
        zb: l.qd,
        B: 2050,
        a: 2
    };
    e["Fade Random"] = {
        e: 1e3,
        r: 30,
        l: 8,
        k: 4,
        a: 2
    };
    e["Fade Swirl"] = {
        e: 800,
        r: 30,
        l: 8,
        k: 4,
        zb: l.md,
        a: 2
    };
    e["Fade ZigZag"] = {
        e: 800,
        r: 30,
        l: 8,
        k: 4,
        zb: l.sd,
        B: 260,
        a: 2
    };
    f.Fade = "{$Duration:700,$Opacity:2,$Brother:{$Duration:1000,$Opacity:2}}";
    f["Fade in L"] = "{$Duration:1200,$During:{$Left:[0.3,0.7]},$FlyDirection:1,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade in R"] = "{$Duration:1200,$During:{$Left:[0.3,0.7]},$FlyDirection:2,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade in T"] = "{$Duration:1200,$During:{$Top:[0.3,0.7]},$FlyDirection:4,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade in B"] = "{$Duration:1200,$During:{$Top:[0.3,0.7]},$FlyDirection:8,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade in LR"] = "{$Duration:1200,$Cols:2,$During:{$Left:[0.3,0.7]},$FlyDirection:1,$ChessMode:{$Column:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade in LR Chess"] = "{$Duration:1200,$Cols:2,$During:{$Top:[0.3,0.7]},$FlyDirection:4,$ChessMode:{$Column:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade in TB"] = "{$Duration:1200,$Rows:2,$During:{$Top:[0.3,0.7]},$FlyDirection:4,$ChessMode:{$Row:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade in TB Chess"] = "{$Duration:1200,$Rows:2,$During:{$Left:[0.3,0.7]},$FlyDirection:1,$ChessMode:{$Row:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade in Corners"] = "{$Duration:1200,$Cols:2,$Rows:2,$During:{$Left:[0.3,0.7],$Top:[0.3,0.7]},$FlyDirection:5,$ChessMode:{$Column:3,$Row:12},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$ScaleVertical:0.3,$Opacity:2}";
    f["Fade out L"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:1,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade out R"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:2,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade out T"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:4,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade out B"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:8,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade out LR"] = "{$Duration:1200,$Cols:2,$SlideOut:true,$FlyDirection:1,$ChessMode:{$Column:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade out LR Chess"] = "{$Duration:1200,$Cols:2,$SlideOut:true,$FlyDirection:8,$ChessMode:{$Column:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade out TB"] = "{$Duration:1200,$Rows:2,$SlideOut:true,$FlyDirection:4,$ChessMode:{$Row:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2}";
    f["Fade out TB Chess"] = "{$Duration:1200,$Rows:2,$SlideOut:true,$FlyDirection:2,$ChessMode:{$Row:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2}";
    f["Fade out Corners"] = "{$Duration:1200,$Cols:2,$Rows:2,$During:{$Left:[0.3,0.7],$Top:[0.3,0.7]},$SlideOut:true,$FlyDirection:5,$ChessMode:{$Column:3,$Row:12},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$ScaleVertical:0.3,$Opacity:2}";
    f["Fade Fly in L"] = "{$Duration:1200,$During:{$Left:[0.3,0.7]},$FlyDirection:1,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in R"] = "{$Duration:1200,$During:{$Left:[0.3,0.7]},$FlyDirection:2,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in T"] = "{$Duration:1200,$During:{$Top:[0.3,0.7]},$FlyDirection:4,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in B"] = "{$Duration:1200,$During:{$Top:[0.3,0.7]},$FlyDirection:8,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in LR"] = "{$Duration:1200,$Cols:2,$During:{$Left:[0.3,0.7]},$FlyDirection:1,$ChessMode:{$Column:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in LR Chess"] = "{$Duration:1200,$Cols:2,$During:{$Top:[0.3,0.7]},$FlyDirection:4,$ChessMode:{$Column:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in TB"] = "{$Duration:1200,$Rows:2,$During:{$Top:[0.3,0.7]},$FlyDirection:4,$ChessMode:{$Row:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in TB Chess"] = "{$Duration:1200,$Rows:2,$During:{$Left:[0.3,0.7]},$FlyDirection:1,$ChessMode:{$Row:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly in Corners"] = "{$Duration:1200,$Cols:2,$Rows:2,$During:{$Left:[0.3,0.7],$Top:[0.3,0.7]},$FlyDirection:5,$ChessMode:{$Column:3,$Row:12},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out L"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:1,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out R"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:2,$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out T"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:4,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out B"] = "{$Duration:1200,$SlideOut:true,$FlyDirection:8,$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out LR"] = "{$Duration:1200,$Cols:2,$SlideOut:true,$FlyDirection:1,$ChessMode:{$Column:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out LR Chess"] = "{$Duration:1200,$Cols:2,$SlideOut:true,$FlyDirection:4,$ChessMode:{$Column:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out TB"] = "{$Duration:1200,$Rows:2,$SlideOut:true,$FlyDirection:4,$ChessMode:{$Row:12},$Easing:{$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out TB Chess"] = "{$Duration:1200,$Rows:2,$SlideOut:true,$FlyDirection:1,$ChessMode:{$Row:3},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$Opacity:2,$Outside:true}";
    f["Fade Fly out Corners"] = "{$Duration:1200,$Cols:2,$Rows:2,$During:{$Left:[0.3,0.7],$Top:[0.3,0.7]},$SlideOut:true,$FlyDirection:5,$ChessMode:{$Column:3,$Row:12},$Easing:{$Left:$JssorEasing$.$EaseInCubic,$Top:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$ScaleHorizontal:0.3,$ScaleVertical:0.3,$Opacity:2,$Outside:true}";
    f["Fade Clip in H"] = "{$Duration:1200,$Delay:20,$Clip:3,$Assembly:260,$Easing:{$Clip:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$Opacity:2}";
    f["Fade Clip in V"] = "{$Duration:1200,$Delay:20,$Clip:12,$Assembly:260,$Easing:{$Clip:$JssorEasing$.$EaseInCubic,$Opacity:$JssorEasing$.$EaseLinear},$Opacity:2}";
    f["Fade Clip out H"] = "{$Duration:1200,$Delay:20,$Clip:3,$SlideOut:true,$Assembly:260,$Easing:{$Clip:$JssorEasing$.$EaseOutCubic,$Opacity:$JssorEasing$.$EaseLinear},$Opacity:2}";
    f["Fade Clip out V"] = "{$Duration:1200,$Delay:20,$Clip:12,$SlideOut:true,$Assembly:260,$Easing:{$Clip:$JssorEasing$.$EaseOutCubic,$Opacity:$JssorEasing$.$EaseLinear},$Opacity:2}";
    f["Fade Stairs"] = "{$Duration:800,$Delay:30,$Cols:8,$Rows:4,$Formation:$JssorSlideshowFormations$.$FormationStraightStairs,$Assembly:2050,$Opacity:2}";
    f["Fade Random"] = "{$Duration:1000,$Delay:30,$Cols:8,$Rows:4,$Opacity:2}";
    f["Fade Swirl"] = "{$Duration:800,$Delay:30,$Cols:8,$Rows:4,$Formation:$JssorSlideshowFormations$.$FormationSwirl,$Opacity:2}";
    f["Fade ZigZag"] = "{$Duration:800,$Delay:30,$Cols:8,$Rows:4,$Formation:$JssorSlideshowFormations$.$FormationZigZag,$Assembly:260,$Opacity:2}";
    a.j(e, function(a) {
        v.push(a)
    });
    jssor_slider1_starter = function(g) {
        var d = new t(g, {
            Qb: c,
            Xc: 1e3,
            ac: 3,
            Rb: 1,
            Zc: {
                O: u,
                Tb: v,
                Ae: 1,
                ie: c
            }
        });
        PlaySlideshowTransition = function(b) {
            a.Jc(b);
            a.S(b);
            try {
                var h = a.Fc(b),
                    g = a.Re(h);
                d.ne();
                d.oe([e[g]]);
                var i = f[g],
                    c = a.kb("stTransition");
                if (c) c.value = i
            } catch (j) {}
        };
        TransitionTextBoxClickEventHandler = function(c) {
            a.S(c);
            a.Jc(c);
            b.select()
        };
        var b = a.kb("stTransition");
        a.z(b, "click", TransitionTextBoxClickEventHandler)
    }
})(window, document, Math, null, true, false)