# Práctica 1.2: Servidor Flask en Ubuntu (Linux)

## Objetivo
El objetivo es montar un **servidor web sencillo con Flask** en Ubuntu, prepararlo en un entorno local y, opcionalmente, publicarlo en la nube.  
A lo largo del documento aprenderás a:

- Instalar **Python 3**, **pip3** y **Flask**.  
- Crear y activar un **entorno virtual**.  
- Ejecutar el servidor Flask en **el puerto 5000**.  
- Publicar el puerto para que tu **API sea accesible desde fuera**.

Cada paso se explica con detalle para que puedas seguirlo sin perderte.

---

## Comprobar Python 3 y pip3
```bash
# Comprobar versión de Python 3
python3 --version

# Comprobar versión de pip3
pip3 --version
```
## Instalar Flask
```bash
pip3 install flask

```
##  Creación del entorno virtual
```bash
python -m venv venv
source venv/bin/activate
```
## Crear el archivo del servidor
```bash
from flask import Flask

app = Flask(__name__)

@app.route('/')
def home():
    return '¡Servidor Flask funcionando en Ubuntu!'

if __name__ == '__main__':
    app.run(port=5000)

```
##  Ejecutar el servidor 
```bash
python3 app.py

```
### Servidor Flask en Ubuntu
![Servidor Flask en Ubuntu](/Captura%20desde%202025-10-23%2019-21-27.png)

### 4 ENDSPOINT
![4 ENDSPOINT](/Captura%20desde%202025-10-23%2020-09-40.png)
