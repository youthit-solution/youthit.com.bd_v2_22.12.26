/*=============== Nav Toggle ===============*/
const hasTreeView = document.querySelectorAll('.has-treeview')

// 1. select each item
hasTreeView.forEach((item) =>{
    const navToggle = item.querySelector('.nav-toggle')

    // 2. Select each header click
    navToggle.addEventListener('click', () =>{
        // 7. Create the tag
        const openItem = document.querySelector('.active')
        
        // 5. Call toggle item function
        toggleItem(item)

        // 8. Check if the class exists
        if(openItem && openItem!== item){
            toggleItem(openItem)
        }
    })
})

// 3. Create a constant type function
const toggleItem = (item) =>{
    // 3.1 Create the variable
    const navTreeView = item.querySelector('.nav-treeview')

    // 6. If there is another element that contains the accorion-open class that removes its class
    if(item.classList.contains('active')){
        navTreeView.removeAttribute('style')
        item.classList.remove('active')
    }else{
        // 4. Add the maximum height of the content
        navTreeView.style.height = navTreeView.scrollHeight + 'px'
        item.classList.add('active')
    }
}