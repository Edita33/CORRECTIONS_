    function FicheClient(param,param2) {
       window.location.href = `view-fiche-client.php?id=${param}&tel=${param2}`;
       //alert("Coucouc "+param);
    }

    function ActionBtn(param,param2) {
        switch (param) {
           //case "select" : alert(`Vous consultez le ${param2}`);break; FicheClient(param,param2)
            case "delete" : alert(`Vous supprimer le ${param2}`);break;  //DelClient(param,param2)
            case "update" : window.location.href = `fiche-client-update.php?code=${param}&id=${param2}`;//alert(`Vous modifier le ${param2}`);break; //UpClient(param,param2)
       }
    }

    function menu(param) {
        switch (param) {
            case 1 : window.location.href="clients.php?out&view=tab";break;
            case 2 : window.location.href="clients-add.php?in";break;
        }
    }