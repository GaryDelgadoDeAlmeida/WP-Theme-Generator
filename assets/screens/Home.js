import React from "react";
import Header from "../components/Header"
import ThemeGeneratorForm from "../forms/ThemeGeneratorForm";

export default function Home() {

    return (
        <Header>
            {/* <div className={"page-hero"}>
                <div className={"hero-background"}>
                    <div className={"hero-superposition"}></div>
                </div>
                <div className={"hero-wrapper"}>
                    <h1 className={"-hero-title"}>Home</h1>
                </div>
            </div> */}

            <div className={"page-section"}>
                <div className={"page-wrapper"}>
                    <div className={"card"}>
                        <div className={"-content"}>
                            <ThemeGeneratorForm />
                        </div>
                    </div>
                </div>
            </div>
        </Header>
    )
}
