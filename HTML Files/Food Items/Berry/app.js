let openShopping = document.querySelector('.shopping');
let closeShopping = document.querySelector('.closeShopping');
let list = document.querySelector('.list');
let listCard = document.querySelector('.listCard');
let body = document.querySelector('body');
let total = document.querySelector('.total');
let quantity = document.querySelector('.quantity');

openShopping.addEventListener('click', ()=>{
    body.classList.add('active');
})
closeShopping.addEventListener('click', ()=>{
    body.classList.remove('active');
})

let products = [
    {
        id: 1,
        name: 'Black Berry 100g',
        image: '1.jpg',
        price: 300
    },
    {
        id: 2,
        name: 'Blue Berry 100g',
        image: '2.jpg',
        price: 280
    },
    {
        id: 3,
        name: 'Straw Berry 100g',
        image: '3.jpg',
        price: 400
    },
    {
        id: 3,
        name: 'Boysenberry 100g',
        image: '4.jpg',
        price: 300
    },
    {
        id: 3,
        name: 'Custard Apple 100g',
        image: '5.jpg',
        price: 240
    },
    {
        id: 3,
        name: 'Dewberry 100g',
        image: '6.jpg',
        price: 420
    },
    {
        id: 3,
        name: 'Loganberry 100g',
        image: '7.jpg',
        price: 480
    },
    {
        id: 3,
        name: 'Marionberry 100g',
        image: '8.jpg',
        price: 250
    },
    {
        id: 3,
        name: 'Sugar Apple 100g',
        image: '9.jpg',
        price: 300
    },
    {
        id: 3,
        name: 'Tayberry 100g',
        image: '10.jpg',
        price: 200
    },
];
let listCards  = [];
function initApp(){
    products.forEach((value, key) =>{
        let newDiv = document.createElement('div');
        newDiv.classList.add('item');
        newDiv.innerHTML = `
            <img src="image/${value.image}">
            <div class="title">${value.name}</div>
            <div class="price">${value.price.toLocaleString()}</div>
            <button onclick="addToCard(${key})">Add To Card</button>`;
        list.appendChild(newDiv);
    })
}
initApp();
function addToCard(key){
    if(listCards[key] == null){
        // copy product form list to list card
        listCards[key] = JSON.parse(JSON.stringify(products[key]));
        listCards[key].quantity = 1;
    }
    reloadCard();
}
function reloadCard(){
    listCard.innerHTML = '';
    let count = 0;
    let totalPrice = 0;
    listCards.forEach((value, key)=>{
        totalPrice = totalPrice + value.price;
        count = count + value.quantity;
        if(value != null){
            let newDiv = document.createElement('li');
            newDiv.innerHTML = `
                <div><img src="image/${value.image}"/></div>
                <div>${value.name}</div>
                <div>${value.price.toLocaleString()}</div>
                <div>
                    <button onclick="changeQuantity(${key}, ${value.quantity - 1})">-</button>
                    <div class="count">${value.quantity}</div>
                    <button onclick="changeQuantity(${key}, ${value.quantity + 1})">+</button>
                </div>`;
                listCard.appendChild(newDiv);
        }
    })
    total.innerText = totalPrice.toLocaleString();
    quantity.innerText = count;
}
function changeQuantity(key, quantity){
    if(quantity == 0){
        delete listCards[key];
    }else{
        listCards[key].quantity = quantity;
        listCards[key].price = quantity * products[key].price;
    }
    reloadCard();
}