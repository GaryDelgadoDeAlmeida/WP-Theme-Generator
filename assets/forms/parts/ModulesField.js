import React, { useEffect } from "react";
import PrivateResources from "../../hooks/PrivateResources"
import Notification from "../../components/Notification";
import { findParent } from "../../hooks/DomControl"

export default function ModulesField({fieldName = "modules", fieldValue = [], updateCredentials}) {

    const { loading, items, load, error } = PrivateResources(`${window.location.origin}/api/theme-modules`)

    useEffect(() => {
        load()
    }, [])

    const handleChange = (e) => {
        let inputs = findParent(e.currentTarget, "radios-options").querySelectorAll(`input[type='checkbox'][name='${fieldName}[]']`)
        let selectedCheckboxs = []
        for(let $i = 0; $i < inputs.length; $i++) {
            if(inputs[$i].checked === true) {
                selectedCheckboxs.push(inputs[$i].value)
            }
        }

        updateCredentials(fieldName, selectedCheckboxs)
    }

    return (
        <div className={"form-radios"}>
            <label>Modules</label>
            <div className={"radios-options"}>
                {loading && (
                    <Notification classname={"information"} message={"Chargement ..."} />
                )}

                {!loading && (
                    <>
                        {Object.keys(error).length > 0 && (
                            <Notification classname={"danger"} message={error.response.data.message ?? error.response.data.detail} />
                        )}

                        {Object.keys(items).length > 0 && Object.keys(error).length == 0 && (
                            Object.keys(items.results ?? {}).length > 0 ? (
                                Object.values(items.results).map((item, index) => (
                                    <label key={index} className={"radio"}>
                                        <input
                                            type={"checkbox"}
                                            name={`${fieldName}[]`}
                                            onChange={(e) => handleChange(e, "modules")}
                                            value={item.key}
                                            checked={fieldValue.indexOf(item.key) != -1 ? "checked" : false}
                                        />
                                        <span>{item.value}</span>
                                    </label>
                                ))
                            ) : (
                                <Notification classname={"danger"} message={"Il n'y a aucun modules déclarés."} />
                            )
                        )}
                    </>
                )}
            </div>
        </div>
    )
}
