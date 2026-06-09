const select = document.querySelector('#update_project');
const nameInput = document.querySelector('#update_name');
const priceInput = document.querySelector('#update_price');
const areaInput = document.querySelector('#update_area');
const heightInput = document.querySelector('#update_height');
const roomsInput = document.querySelector('#update_rooms');
const garageInput = document.querySelector('#update_garage');
const descriptionInput = document.querySelector('#update_description');

select.addEventListener('change', function () {
    const id = this.value;

    const house = houses.find(h => h.id == id);

    if (!house) return;

    nameInput.value = house.name;
    priceInput.value = house.price_per_meter;
    areaInput.value = house.area;
    heightInput.value = house.height;
    roomsInput.value = house.rooms;
    garageInput.checked = house.garage == 1;
    descriptionInput.value = house.description;
});