document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.contact-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const msg = document.getElementById('message-confirmation');

        fetch('save_contact1.php', {
            method: 'POST',
            body: formData
        })
        .then(() => {
            msg.style.display = 'block';
            this.reset();
            setTimeout(() => { msg.style.display = 'none'; }, 4000);
        })
        .catch(() => {
            alert('Une erreur est survenue.');
        });
    });
});
