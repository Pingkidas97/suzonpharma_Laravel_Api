
function admindashboard(mainContent)
{
    document.getElementById("mainSection").innerHTML='';
    var nav=createHtmlElement({tag:"nav",className:'adminDeshboard'});

    for (let index = 0; index < 6; index++) {
        var div=createHtmlElement({tag:"div",className:'adminDeshboardgrid'});
        nav.appendChild(div);
    }
    document.querySelector("#mainSection").appendChild(nav);
}
