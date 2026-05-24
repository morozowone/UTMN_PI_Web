const MENU_CONFIG = {
    PIZZAS: {
        "Маргарита": { price: 500, calories: 300 },
        "Пепперони": { price: 800, calories: 400 },
        "Баварская": { price: 700, calories: 450 }
    },
    SIZES: {
        "Большая": { price: 200, calories: 200 },
        "Маленькая": { price: 100, calories: 100 }
    },
    TOPPINGS: {
        "сливочная моцарелла": { price: 50, calories: 20 },
        "сырный борт": { price_small: 150, price_large: 300, calories: 50 },
        "чедер": { price_small: 150, price_large: 300, calories: 50 },
        "пармезан": { price_small: 150, price_large: 300, calories: 50 }
    }
};

class PizzaOrder {
    constructor(pizzaType, size) {
        this.type = pizzaType;
        this.size = size;
        this.toppingsList = [];
    }

    addTopping(topping) { this.toppingsList.push(topping); }
    removeTopping(topping) { this.toppingsList = this.toppingsList.filter(t => t !== topping); }
    getToppings() { return this.toppingsList; }
    getSize() { return this.size; }
    getPizzaType() { return this.type; }

    calculatePrice() {
        let price = MENU_CONFIG.PIZZAS[this.type].price + MENU_CONFIG.SIZES[this.size].price;
        this.toppingsList.forEach(t => {
            const item = MENU_CONFIG.TOPPINGS[t];
            price += (this.size === "Маленькая") ? (item.price_small || item.price) : (item.price_large || item.price);
        });
        return price;
    }

    calculateCalories() {
        let cals = MENU_CONFIG.PIZZAS[this.type].calories + MENU_CONFIG.SIZES[this.size].calories;
        this.toppingsList.forEach(t => cals += MENU_CONFIG.TOPPINGS[t].calories);
        return cals;
    }
}

document.getElementById('calculateBtn').addEventListener('click', () => {
    const type = document.getElementById('pizzaType').value;
    const size = document.getElementById('size').value;
    
    if(!type || !size) return alert("Выберите параметры!");

    const myPizza = new PizzaOrder(type, size);
    document.querySelectorAll('#toppingsDiv input:checked').forEach(el => myPizza.addTopping(el.value));

    const resultField = document.getElementById('result');
    resultField.innerHTML = `Итого к оплате: <b>${myPizza.calculatePrice()} руб.</b><br>Энергетическая ценность: <b>${myPizza.calculateCalories()} ккал.</b>`;
});