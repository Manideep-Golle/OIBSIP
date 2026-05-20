function convertTemperature(){

    // Get Values

    let temperature =
        parseFloat(
            document.getElementById("temperature").value
        );

    let fromUnit =
        document.getElementById("fromUnit").value;

    let toUnit =
        document.getElementById("toUnit").value;

    let result =
        document.getElementById("result");

    // Validation

    if(isNaN(temperature)){

        result.innerHTML =
            "❌ Please enter a valid number";

        return;
    }

    // Same Unit

    if(fromUnit === toUnit){

        result.innerHTML =
            `✅ ${temperature}° remains same`;

        return;
    }

    // Convert to Celsius First

    let celsius;

    if(fromUnit === "celsius"){

        celsius = temperature;
    }

    else if(fromUnit === "fahrenheit"){

        celsius = (temperature - 32) * 5/9;
    }

    else if(fromUnit === "kelvin"){

        celsius = temperature - 273.15;
    }

    // Convert Celsius to Target Unit

    let finalResult;

    if(toUnit === "celsius"){

        finalResult = celsius;
    }

    else if(toUnit === "fahrenheit"){

        finalResult = (celsius * 9/5) + 32;
    }

    else if(toUnit === "kelvin"){

        finalResult = celsius + 273.15;
    }

    // Show Result

    result.innerHTML =

        `🌟 Converted Temperature:
         ${finalResult.toFixed(2)}°`;
}
