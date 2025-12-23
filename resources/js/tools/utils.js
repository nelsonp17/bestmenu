import alertService from "@/services/alertService";
export const export_xls = (data, name_file="Report") => {
    const blob = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = name_file;
    link.click();
    URL.revokeObjectURL(link.href);
}

export const handleClickXLS = async (loading, name, callback, errorLog) => {
    loading.isActive = true;
    try{
        const data = await callback(); // data
        if(data===undefined){
            alertService.error( errorLog );
            return
        }
        console.log(data)
        export_xls(data, name) // genera el link xls para descargar
    }catch(error){
        console.log(error)
        alertService.error( errorLog );
    }finally{
        loading.isActive = false;
    }
}
