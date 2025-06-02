const express = require("express");
const path = require("path");
const {handleContactForm} = require("./form");
const app = express();

// Servire file statici dalla cartella public
app.use(express.static(path.join(__dirname, "public")));

//middleware per richiesta post
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Route 
app.route("/")
// chiamata get per visualizzare portafoglio
.get("/", (req, res) => {
    res.sendFile(path.join(__dirname, "public", "index.html"));
})
// chiamata post per gestione form
.post("/", async (req, res) => {
     try {
            const result = await handleContactForm(req.body);
            
            if (result.success) {
                console.log('✅ Form processato con successo');
                res.json(result);
            } else {
                console.log('⚠️ Errore validazione:', result.message);
                res.status(400).json(result);
            }
            
        } catch (error) {
            console.error("Errore server:", error);
            res.status(500).json({
                success: false,
                message: 'Errore del server. Riprova più tardi.'
            });
        }
    });

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
    console.log(`Server in esecuzione http://localhost:${PORT}`);
});