
function toggle_button(evt)
{
    button_area = evt.currentTarget;
    if(button_area.classList.contains('off')){
        button_area.classList.remove('off');
        button_area.nextElementSibling.value=1;
    }
    else
    {
        button_area.classList.add('off');
        button_area.nextElementSibling.value=0;
    }
    // let url = button_area.dataset.url;
    CallForshowTable(evt.currentTarget);



}

function addEventTotoggle_button()
{
        document.querySelectorAll('.button_area').forEach((ele,i,arr)=>{
        ele.addEventListener('click',toggle_button);
    });
}
