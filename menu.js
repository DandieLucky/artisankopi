const element = id => document.getElementById(id);
const backend = window.ARTISAN_BACKEND;
const table = new URLSearchParams(location.search).get("table");
let items = [];
let category = "";
let online = false;

function backendMenu(product) {
    const url = new URL("/menu", backend);
    if (table) url.searchParams.set("table", table);
    if (product) url.searchParams.set("product", product);
    return url.href;
}

function render() {
    const term = element("search").value.trim().toLocaleLowerCase("id");
    const matches = items.filter(item => (!category || item.category === category)
        && item.name.toLocaleLowerCase("id").includes(term));
    element("empty").hidden = matches.length > 0;
    element("products").replaceChildren(...matches.map(item => {
        const card = element("card").content.cloneNode(true);
        for (const [selector, value] of Object.entries({
            ".card-category": item.category, ".card-title": item.name, ".card-desc": item.description,
            ".card-price": new Intl.NumberFormat("id-ID", {style:"currency",currency:"IDR",maximumFractionDigits:0}).format(item.price)
        })) card.querySelector(selector).textContent = value;
        if (item.image) {
            const img = new Image();
            img.src = item.image;
            img.alt = item.name;
            img.loading = "lazy";
            card.querySelector(".card-image").replaceChildren(img);
        }
        if (online) {
            const link = card.querySelector("a");
            link.href = backendMenu(item.slug);
            link.hidden = false;
        }
        return card;
    }));
}

function categories() {
    const container = element("categories");
    container.replaceChildren(...["", ...new Set(items.map(i => i.category))].map(name => {
        const button = document.createElement("button");
        button.className = "filter-btn" + (name === category ? " active" : "");
        button.textContent = name || "Semua";
        button.setAttribute("aria-pressed", String(name === category));
        button.onclick = () => { category = name; categories(); render(); };
        return button;
    }));
}

async function load(url) {
    const response = await fetch(url, {headers:{Accept:"application/json"}, credentials:"omit", signal:AbortSignal.timeout(60000)});
    if (!response.ok) throw new Error("Menu unavailable");
    return response.json();
}

element("search").addEventListener("input", render);
try {
    items = await load("./menu.json");
    categories();
    render();
    element("status").textContent = backend ? "Menghubungkan ke kedai…" : "Pratinjau menu. Pemesanan belum dibuka.";
    if (backend) {
        items = await load(new URL("/catalog", backend));
        online = true;
        category = "";
        categories();
        render();
        const cart = new URL("/menu", backend);
        cart.searchParams.set("open", "cart");
        if (table) cart.searchParams.set("table", table);
        element("cart").href = cart.href;
        element("track").href = new URL("/track-order", backend).href;
        element("actions").hidden = false;
        element("status").textContent = "";
    }
} catch {
    element("status").textContent = "Menu langsung belum tersedia. Muat ulang untuk mencoba lagi.";
}
