$('.formDelete').submit(function(e){
    e.preventDefault();
    Swal.fire({
    title: '¿Desea eliminar el registro?',
    text: "",
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    cancelButtonText: 'No',
    confirmButtonText: 'Si'
    }).then((result) => {
    if (result.isConfirmed) {
        this.submit();
    }
    })
});