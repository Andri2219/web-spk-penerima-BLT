/* JavaScript - Expand/Collapse Dropdown */
document.addEventListener('DOMContentLoaded', function() {
    const expandableMenus = document.querySelectorAll('.menu-card.expandable');
    
    expandableMenus.forEach(menu => {
        const toggle = menu.querySelector('.dropdown-toggle');
        
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            menu.classList.toggle('active');
            
            // Close other open menus
            expandableMenus.forEach(otherMenu => {
                if (otherMenu !== menu && otherMenu.classList.contains('active')) {
                    otherMenu.classList.remove('active');
                }
            });
        });
    });
});