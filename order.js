// order.js: the order list on the menu page (from week 6)

const addButtons = document.querySelectorAll(".add");
const summary = document.querySelector("#order-summary");
const orderList = document.querySelector("#order-list");
let itemCount = 0;
let total = 0;

function addToOrder(event) {
  const button = event.target;
  const card = button.parentElement;
  const price = Number(button.dataset.price);

  itemCount = itemCount + 1;
  total = total + price;
  summary.textContent = `${itemCount} items, total ${total} TL`;
  card.classList.add("selected");

  const name = card.querySelector("h2").textContent;
  const item = document.createElement("li");
  item.textContent = `${name}: ${price} TL`;
  orderList.appendChild(item);
}

for (const button of addButtons) {
  button.addEventListener("click", addToOrder);
}

const clearButton = document.querySelector("#clear");

function clearOrder() {
  itemCount = 0;
  total = 0;
  summary.textContent = "No items yet.";
  orderList.textContent = "";
  for (const card of document.querySelectorAll(".card")) {
    card.classList.remove("selected");
  }
}

clearButton.addEventListener("click", clearOrder);
