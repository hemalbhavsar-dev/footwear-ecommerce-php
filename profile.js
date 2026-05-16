
// edit Profile Information button
const editInfoButton = document.querySelector('.edit-info');
editInfoButton.addEventListener('click', () => {

});

// Edit Profile Picture Button
const editPictureButton = document.querySelector('.edit-button');
editPictureButton.addEventListener('click', () => {
    alert('Feature to edit profile picture coming soon!');
});

// edit Profile Information Button
const editInfoButton1 = document.querySelector('.edit-info');
const profileInfoContainer = document.querySelector('.profile-info');

editInfoButton.addEventListener('click', () => {
    // Get current profile info
    const name = profileInfoContainer.querySelector('h1').innerText;
    const email = profileInfoContainer.querySelector('p:nth-child(2)').innerText.replace('Email: ', '');
    const phone = profileInfoContainer.querySelector('p:nth-child(3)').innerText.replace('Phone: ', '');
    const address = profileInfoContainer.querySelector('p:nth-child(4)').innerText.replace('Address: ', '');

    // Create input fields for editing
    profileInfoContainer.innerHTML = `
        <label for='name'>Name:</label>
        <input type='text' id='name' value='${name}'>
        
        <label for='email'>Email:</label>
        <input type='email' id='email' value='${email}'>
        
        <label for='phone'>Phone:</label>
        <input type='tel' id='phone' value='${phone}'>
        
        <label for='address'>Address:</label>
        <textarea id='address'>${address}</textarea>
        
        <button id='save-info'>Save</button>
    `;

    // Save Button Logic
    const saveButton = document.getElementById('save-info');
    saveButton.addEventListener('click', () => {
        const updatedName = document.getElementById('name').value;
        const updatedEmail = document.getElementById('email').value;
        const updatedPhone = document.getElementById('phone').value;
        const updatedAddress = document.getElementById('address').value;

        // Update profile information display
        profileInfoContainer.innerHTML = `
            <h1>${updatedName}</h1>
            <p>Email: ${updatedEmail}</p>
            <p>Phone: ${updatedPhone}</p>
            <p>Address: ${updatedAddress}</p>
            <button class='edit-info'>Edit Information</button>
        `;

        // Reattach edit functionality to the new button
        document.querySelector('.edit-info').addEventListener('click', () => {
            editInfoButton.click(); // Trigger the edit process again
        });
    });
});
