const profileHeader = document.querySelector('.profileHeader');
const profilePanel = document.querySelector('.profilePanel');
const backProfileBtn = document.getElementById('backProfileBtn');
const editBtn = document.getElementById('editProfile');
const editProfilePanel = document.querySelector('.editProfilePanel');


profileHeader.addEventListener('click', function(){

    profilePanel.classList.add('profilePanelVisible')

});

backProfileBtn.addEventListener('click' , function(){

    profilePanel.classList.remove('profilePanelVisible');
})

editBtn.addEventListener('click' , function(){
   
    editProfilePanel.style.visibility ="visible";

});

