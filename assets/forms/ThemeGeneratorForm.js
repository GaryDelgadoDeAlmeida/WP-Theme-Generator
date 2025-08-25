import React, { useState } from "react";
import Notification from "../components/Notification"
import ModulesField from "./parts/ModulesField"
import axios from "axios";

export default function ThemeGeneratorForm() {

    const [formResponse, setFormResponse] = useState({})
    const [credentials, setCredentials] = useState({
        name: "",
        modules: [],
        pages: [
            {
                name: "home.php",
                type: "page",
                modules: []
            },
            {
                name: "template-contact.php",
                type: "page",
                modules: []
            }
        ],
        selectedPage: ""
    })
    const [currentStep, setCurrentStep] = useState("step-1")

    const handleSteps = (step) => {
        setCurrentStep(step)
    }

    const handleChange = (e, fieldName) => {
        setFormResponse({})

        setCredentials({
            ...credentials,
            [fieldName]: e.currentTarget.value
        })
    }

    const handleClickPages = (e) => {
        e.preventDefault()
        setFormResponse({})

        let pageToAdd = document.getElementById("pages")
        if(pageToAdd.value.length == 0) {
            setFormResponse({classname: "warning", message: "Le champ 'pages' doit contenir une valeur pour l'ajouter dans la liste des template a créer"})
            return
        }

        setCredentials({
            ...credentials,
            pages: [
                ...credentials.pages,
                {
                    name: pageToAdd.value.toLowerCase(),
                    type: "page",
                    modules: []
                }
            ]
        })

        pageToAdd.value = ""
    }

    const handleAddPageModules = (e, module) => {
        setFormResponse({})

        if(credentials.selectedPage == "") {
            setFormResponse({classname: "danger", message: "Une page doit être sélectionner pour lui ajouter un module"})
            return
        }

        if(credentials.modules.indexOf(module) === -1) {
            setFormResponse({classname: "danger", message: "Le module a ajouté doit faire parti de la liste de modules précédemment sélectionnées"})
            return
        }

        let pages = [...credentials.pages]
        pages.forEach((page) => {
            if(page.name == credentials.selectedPage && page.modules.indexOf(module) === -1) {
                page.modules = [
                    ...page.modules,
                    module
                ]
            }
        })

        setCredentials({
            ...credentials,
            pages: [
                ...pages
            ]
        })
    }

    const handleSubmit = (e) => {
        e.preventDefault()

        axios
            .post(`${window.location.origin}/api/theme-generator`, credentials, {
                headers: {
                    "Content-Type": "application/json",
                }
            })
            .then((response) => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(new Blob([blob]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', decodeURI('themes.zip'));
                document.body.appendChild(link);
                link.click();
                window.URL.revokeObjectURL(url);
                link.remove();
                // setError(false)

                setFormResponse({classname: "success", message: `Le thème a bien été généré. Si le téléchargement ne démarre pas automatiquement, veuillez cliqué <a href="#">ici</a>`})
            })
            .catch((error) => {
                let errorMessage = "An error has been encountered. Please retry more later"
                if(error.response.data.message) {
                    errorMessage = error.response.data.message
                } else if(error.response.data.detail) {
                    errorMessage = error.response.data.detail
                }

                setFormResponse({classname: "danger", message: errorMessage})
            })
        ;
    }

    return (
        <>
            {Object.keys(formResponse).length > 0 && (
                <Notification {...formResponse} />
            )}

            <form onSubmit={(e) => handleSubmit(e)}>
                {currentStep == "step-1" && (
                    <>
                        <div className={"form-field"}>
                            <input
                                type={"text"}
                                maxLength={255}
                                placeholder={"Le nom du theme"}
                                value={credentials.name}
                                onChange={(e) => handleChange(e, "name")}
                                required
                            />
                        </div>

                        <div className={"form-actions"}>
                            <button type={"button"} className={"btn btn-primary"} onClick={() => handleSteps("step-2")}>Next</button>
                        </div>
                    </>
                )}

                {currentStep == "step-2" && (
                    <>
                        <Notification
                            classname={"information"}
                            message={"Les fichiers (archive.php, single.php, page.php) sont, par défaut, déjà inclus dans le processus de génération du thème. Il faudra ajouter les différents pour ce thème."}
                        />

                        <div className={"form-field-inline"}>
                            <div className={"form-field --full"}>
                                <input
                                    id={"pages"}
                                    type={"text"}
                                    placeholder={"Template name you'll need. Ex: contact => template-contact.php"}
                                />
                            </div>
                            <button
                                type={"button"}
                                className={"btn btn-blue"}
                                onClick={(e) => handleClickPages(e)}
                            >Ajouter</button>
                        </div>

                        <div className={"form-field"}>
                            {credentials.pages.map((item, index) => (
                                <li key={index}>{item.name} (Type: {item.type})</li>
                            ))}
                        </div>

                        <div className={"form-actions"}>
                            <button type={"button"} className={"btn btn-secondary"} onClick={() => handleSteps("step-1")}>Previous</button>
                            <button type={"button"} className={"btn btn-primary"} onClick={() => handleSteps("step-3")}>Next</button>
                        </div>
                    </>
                )}

                {currentStep == "step-3" && (
                    <>
                        <ModulesField
                            fieldValue={credentials.modules}
                            updateCredentials={(fieldName, fieldValue) => {
                                setCredentials({
                                    ...credentials,
                                    [fieldName]: [...fieldValue]
                                })
                            }}
                        />

                        <div className={"form-actions"}>
                            <button type={"button"} className={"btn btn-secondary"} onClick={() => handleSteps("step-2")}>Previous</button>
                            <button type={"button"} className={"btn btn-primary"} onClick={() => handleSteps("step-4")}>Next</button>
                        </div>
                    </>
                )}

                {currentStep == "step-4" && (
                    <>
                        <Notification classname={"information"} message={"This section is still under construction"} />

                        <div className={"form-field-inline"}>
                            <div className={"form-field"}>
                                <label>Liste des modules</label>
                                <ul>
                                    {credentials.modules.map((item, index) => (
                                        <li key={index} onClick={(e) => handleAddPageModules(e, item)}>{item}</li>
                                    ))}
                                </ul>
                            </div>

                            <div className={"form-field"}>
                                <label>Page</label>
                                <select onChange={(e) => handleChange(e, "selectedPage")}>
                                    <option value={""}>Sélectionner une page</option>
                                    {credentials.pages.map((item, index) => (
                                        <option key={index} value={item.name}>{item.name}</option>
                                    ))}
                                </select>

                                <div className={"-list"}>
                                    {credentials.pages.map((item, i) => (
                                        item.name == credentials.selectedPage ? (
                                            item.modules.map((pageModule, j) => (
                                                <li key={j}>{pageModule}</li>
                                            ))
                                        ) : null
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div className={"form-actions"}>
                            <button type={"button"} className={"btn btn-secondary"} onClick={() => handleSteps("step-3")}>Previous</button>
                            <button type={"submit"} className={"btn btn-primary"}>Submit</button>
                        </div>
                    </>
                )}
            </form>
        </>
    )
}
