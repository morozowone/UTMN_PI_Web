const MENU = {
    PIZZAS: { "Маргарита": {p:500, c:300}, "Пепперони": {p:800, c:400}, "Баварская": {p:700, c:450} },
    SIZES: { "Маленькая": {p:100, c:100}, "Большая": {p:200, c:200} },
    TOPPINGS: { "сырный борт": {p:189, c:50}, "моцарелла": {p:99, c:20}, "чедер": {p:99, c:30} }
};

let curT = "Маргарита", curS = "Маленькая", curTops = [];

function calc() {
    let p = MENU.PIZZAS[curT].p + MENU.SIZES[curS].p;
    let c = MENU.PIZZAS[curT].c + MENU.SIZES[curS].c;
    curTops.forEach(t => { p += MENU.TOPPINGS[t].p; c += MENU.TOPPINGS[t].c; });
    document.getElementById('calculateBtn').innerText = `Добавить в корзину за ${p}₽ (${c} кКал)`;
}

document.querySelectorAll('.pizza-card').forEach(el => el.onclick = function() {
    document.querySelectorAll('.pizza-card').forEach(i => i.classList.remove('active'));
    this.classList.add('active');
    curT = this.dataset.value;
    calc();
});

document.querySelectorAll('.size-btn').forEach(el => el.onclick = function() {
    document.querySelectorAll('.size-btn').forEach(i => i.classList.remove('active'));
    this.classList.add('active');
    curS = this.dataset.value;
    calc();
});

document.querySelectorAll('.topping-card').forEach(el => el.onclick = function() {
    this.classList.toggle('active');
    const val = this.dataset.value;
    curTops.includes(val) ? curTops = curTops.filter(i=>i!==val) : curTops.push(val);
    calc();
});

calc();