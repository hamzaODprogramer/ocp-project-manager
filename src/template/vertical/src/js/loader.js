window.addEventListener('load',()=>{
    document.getElementById('loader').style.display = 'none';
    document.getElementsByClassName('wrapper')[0].style.display = 'unset';
});
window.addEventListener('DOMContentLoaded',()=>{
    document.getElementById('loader').style.display = 'unset';
    document.getElementsByClassName('wrapper')[0].style.display = 'none';
});