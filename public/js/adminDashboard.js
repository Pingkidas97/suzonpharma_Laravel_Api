
function admindashboard(mainContent)
{
    document.getElementById("mainSection").innerHTML='';
    var header = createHtmlElement({tag:"header",className:'mainHeader'});
    var div = createHtmlElement({tag:"div",className:'breadcrumbs'});
    var span = createHtmlElement({tag:"span",innerText:'Dashboard',className:'sidebar_item'});
    span.dataset.url=mainContent.dashboardUrl;
    div.appendChild(span);
    header.appendChild(div);
    var main=document.getElementById("mainSection");
    main.className='mainfortable';
    document.getElementById("mainSection").innerHTML='';
    document.querySelector("#mainSection").appendChild(header);



    var nav=createHtmlElement({tag:"nav",className:'adminDeshboard'});


    var dashboardlist=mainContent.sidebar;
            for (let index = 0; index < dashboardlist.length; index++) {
                var element = dashboardlist[index];
                let eleId ="";
                element.name.split(" ").forEach(itm => {
                    eleId+=itm;
                });
                var adminDeshboardgrid=createHtmlElement({tag:"div",className:"adminDeshboardgrid grid",id:eleId});

                    adminDeshboardgrid.dataset.url=element.url;
                    var ContentIcon=createHtmlElement({tag:"div",className:"dashboard_icon "+element.iconId});
                    adminDeshboardgrid.appendChild(ContentIcon);

                    var textbox=createHtmlElement({tag:"div",className:'dashboardText'});
                     var text1=createHtmlElement({tag:"span",innerText:element.total,style:"font-size: 30px;"});
                     textbox.appendChild(text1);
                        textbox.appendChild(createHtmlElement({tag:"br"}));
                        textbox.appendChild(createHtmlElement({tag:"span",innerText:element.name,style:"font-size: 14px;"}));


                     adminDeshboardgrid.appendChild(textbox);
                    var div=createHtmlElement({tag:"div",className:"adminDeshboardfooter",innerText:"View Details"});
                    // var no=createHtmlElement({tag:"span",innerText:"553346"});
                    adminDeshboardgrid.appendChild(div);
                    // adminDeshboardgrid.appendChild(no);
                nav.appendChild(adminDeshboardgrid);
            }
    document.querySelector("#mainSection").appendChild(nav);
}
