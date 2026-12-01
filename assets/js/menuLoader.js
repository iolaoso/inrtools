let menuItems = [];

async function cargarMenu() {

    const response =
        await fetch(
            '/INRtools/backend/menu/getMenu.php'
        );

    menuItems =
        await response.json();

    console.log(
        'MENU CARGADO:',
        menuItems
    );

    generateMenu();
}

cargarMenu();


//console.log(JSON.stringify(menuItems,null,4));