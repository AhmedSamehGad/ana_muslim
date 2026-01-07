#!/usr/bin/env python3
"""
API Documentation Generator for Ana Muslim API
Generates comprehensive documentation in DOCX format
"""

from datetime import datetime
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.style import WD_STYLE_TYPE
import json

class APIDocumentationGenerator:
    def __init__(self):
        self.api_name = "Ana Muslim API"
        self.version = "1.0.0"
        self.base_url = "http://localhost:8000/api"
        self.current_date = datetime.now().strftime("%Y-%m-%d")
        
        # Define all API routes based on your Laravel routes
        self.routes = {
            "authentication": [
                {
                    "method": "POST",
                    "endpoint": "/register",
                    "controller": "Api\\UserController@register",
                    "description": "Register a new user",
                    "auth": "No",
                    "params": ["email", "password", "name"]
                },
                {
                    "method": "POST",
                    "endpoint": "/login",
                    "controller": "Api\\UserController@login",
                    "description": "Login existing user",
                    "auth": "No",
                    "params": ["email", "password"]
                },
                {
                    "method": "GET",
                    "endpoint": "/user",
                    "controller": "None",
                    "description": "Get authenticated user info (Sanctum)",
                    "auth": "Required",
                    "params": []
                }
            ],
            "quran": [
                {
                    "method": "GET",
                    "endpoint": "/juz-with-suras",
                    "controller": "Api\\SuraController@getJuzWithSuras",
                    "description": "Get all Juz with their Surahs",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "GET",
                    "endpoint": "/juz-with-suras-ayahs",
                    "controller": "Api\\SuraController@getJuzWithSurasAyahs",
                    "description": "Get all Juz with Surahs and Ayahs",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "GET",
                    "endpoint": "/juz/{juzNumber}/surahs",
                    "controller": "Api\\SuraController@getSurahsInJuz",
                    "description": "Get all Surahs in a specific Juz",
                    "auth": "No",
                    "params": ["juzNumber (1-30)"]
                },
                {
                    "method": "GET",
                    "endpoint": "/juz/{juzNumber}/ayahs",
                    "controller": "Api\\SuraController@getAyahsInJuz",
                    "description": "Get all Ayahs in a specific Juz",
                    "auth": "No",
                    "params": ["juzNumber (1-30)"]
                },
                {
                    "method": "GET",
                    "endpoint": "/surah/{id}",
                    "controller": "Api\\SuraController@getSurahById",
                    "description": "Get Surah by ID",
                    "auth": "No",
                    "params": ["id (1-114)"]
                },
                {
                    "method": "GET",
                    "endpoint": "/surah/name/{surahName}",
                    "controller": "Api\\SuraController@getAyahsInSurah",
                    "description": "Get Ayahs in Surah by name",
                    "auth": "No",
                    "params": ["surahName (e.g., 'Al-Fatihah')"]
                },
                {
                    "method": "GET",
                    "endpoint": "/surah/{surahName}/ayahs/paginated",
                    "controller": "Api\\SuraController@getAyahsInSurahPaginated",
                    "description": "Get paginated Ayahs in Surah",
                    "auth": "No",
                    "params": ["surahName", "?per_page=10", "?page=1"]
                },
                {
                    "method": "GET",
                    "endpoint": "/surahs/list",
                    "controller": "Api\\SuraController@getAllSurahs",
                    "description": "Get list of all Surahs",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "GET",
                    "endpoint": "/ayah/{surahName}/{ayahNumber}",
                    "controller": "Api\\SuraController@getAyah",
                    "description": "Get specific Ayah by Surah & Ayah number",
                    "auth": "No",
                    "params": ["surahName", "ayahNumber"]
                },
                {
                    "method": "GET",
                    "endpoint": "/search/ayahs",
                    "controller": "Api\\SuraController@searchAyahs",
                    "description": "Search Ayahs by Arabic text",
                    "auth": "No",
                    "params": ["?q=search_term"]
                },
                {
                    "method": "GET",
                    "endpoint": "/quran/statistics",
                    "controller": "Api\\SuraController@getQuranStatistics",
                    "description": "Get Quran statistics",
                    "auth": "No",
                    "params": []
                }
            ],
            "hadith": [
                {
                    "method": "GET",
                    "endpoint": "/collections",
                    "controller": "Api\\HadithController@getAllCollections",
                    "description": "Get all hadith collections",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "GET",
                    "endpoint": "/collections/{id}",
                    "controller": "Api\\HadithController@getCollectionById",
                    "description": "Get collection by ID",
                    "auth": "No",
                    "params": ["id"]
                },
                {
                    "method": "GET",
                    "endpoint": "/collections/name/{name}",
                    "controller": "Api\\HadithController@getCollectionByName",
                    "description": "Get collection by name",
                    "auth": "No",
                    "params": ["name (e.g., 'bukhari', 'muslim')"]
                },
                {
                    "method": "GET",
                    "endpoint": "/collections/{collectionId}/hadiths",
                    "controller": "Api\\HadithController@getHadithsInCollection",
                    "description": "Get all hadiths in a collection",
                    "auth": "No",
                    "params": ["collectionId"]
                },
                {
                    "method": "GET",
                    "endpoint": "/collections/{collectionId}/hadiths/paginated",
                    "controller": "Api\\HadithController@getHadithsInCollectionPaginated",
                    "description": "Get paginated hadiths in collection",
                    "auth": "No",
                    "params": ["collectionId", "?per_page=10", "?page=1"]
                },
                {
                    "method": "GET",
                    "endpoint": "/collections/name/{collectionName}/hadiths",
                    "controller": "Api\\HadithController@getHadithsByCollectionName",
                    "description": "Get hadiths by collection name",
                    "auth": "No",
                    "params": ["collectionName"]
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths",
                    "controller": "Api\\HadithController@getAllHadiths",
                    "description": "Get all hadiths (paginated)",
                    "auth": "No",
                    "params": ["?per_page=10", "?page=1"]
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths/{id}",
                    "controller": "Api\\HadithController@getHadithById",
                    "description": "Get specific hadith by ID",
                    "auth": "No",
                    "params": ["id"]
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths/random",
                    "controller": "Api\\HadithController@getRandomHadith",
                    "description": "Get random hadith",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths/daily",
                    "controller": "Api\\HadithController@getDailyHadith",
                    "description": "Get daily hadith (changes daily)",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths/search",
                    "controller": "Api\\HadithController@searchHadiths",
                    "description": "Search hadiths by text",
                    "auth": "No",
                    "params": ["?q=search_term"]
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths/narrator/{narratorName}",
                    "controller": "Api\\HadithController@searchHadithsByNarrator",
                    "description": "Search hadiths by narrator",
                    "auth": "No",
                    "params": ["narratorName"]
                },
                {
                    "method": "GET",
                    "endpoint": "/hadiths/statistics",
                    "controller": "Api\\HadithController@getHadithStatistics",
                    "description": "Get hadith statistics",
                    "auth": "No",
                    "params": []
                },
                {
                    "method": "POST",
                    "endpoint": "/hadiths",
                    "controller": "Api\\HadithController@createHadith",
                    "description": "Create new hadith (Admin only)",
                    "auth": "Required",
                    "params": ["JSON body: text, narrator, collection_id, etc."]
                },
                {
                    "method": "PUT",
                    "endpoint": "/hadiths/{id}",
                    "controller": "Api\\HadithController@updateHadith",
                    "description": "Update existing hadith (Admin only)",
                    "auth": "Required",
                    "params": ["id", "JSON body"]
                },
                {
                    "method": "DELETE",
                    "endpoint": "/hadiths/{id}",
                    "controller": "Api\\HadithController@deleteHadith",
                    "description": "Delete hadith (Admin only)",
                    "auth": "Required",
                    "params": ["id"]
                }
            ]
        }
        
        # Example responses
        self.examples = {
            "login_request": {
                "email": "user@example.com",
                "password": "password123"
            },
            "login_response": {
                "success": True,
                "message": "Login successful",
                "data": {
                    "user": {
                        "id": 1,
                        "name": "John Doe",
                        "email": "user@example.com",
                        "created_at": "2024-01-15T10:30:00.000000Z"
                    },
                    "token": "1|abcdefghijklmnopqrstuvwxyz123456"
                },
                "status": 200
            },
            "ayah_response": {
                "success": True,
                "message": "Ayah retrieved successfully",
                "data": {
                    "surah_name": "Al-Fatihah",
                    "surah_id": 1,
                    "ayah_number": 1,
                    "arabic_text": "بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ",
                    "translation": "In the name of Allah, the Entirely Merciful, the Especially Merciful.",
                    "juz_number": 1,
                    "page_number": 1
                },
                "status": 200
            },
            "hadith_response": {
                "success": True,
                "message": "Hadith retrieved successfully",
                "data": {
                    "id": 1,
                    "arabic_text": "الحديث الأول عن أمير المؤمنين أبي حفص عمر بن الخطاب...",
                    "translation": "The first hadith from Amir al-Mu'minin Abu Hafs 'Umar ibn al-Khattab...",
                    "narrator": "أبو حفص عمر بن الخطاب",
                    "collection": "Sahih al-Bukhari",
                    "collection_id": 1,
                    "reference": "Book 1, Hadith 1",
                    "grade": "Sahih",
                    "created_at": "2024-01-15T10:30:00.000000Z"
                },
                "status": 200
            },
            "error_response": {
                "success": False,
                "message": "Unauthenticated",
                "data": None,
                "status": 401
            }
        }
        
        # Status codes
        self.status_codes = {
            200: "Success",
            201: "Created",
            400: "Bad Request - Invalid parameters",
            401: "Unauthorized - Authentication required",
            403: "Forbidden - Insufficient permissions",
            404: "Not Found - Resource not found",
            422: "Validation Error - Invalid input data",
            500: "Internal Server Error"
        }

    def _add_header(self, doc, text, level=1):
        """Add a header to the document"""
        heading = doc.add_heading(text, level)
        heading.alignment = WD_ALIGN_PARAGRAPH.LEFT
        
        # Style the heading
        if level == 0:
            heading.style.font.color.rgb = RGBColor(0, 86, 63)  # Islamic green
        elif level == 1:
            heading.style.font.color.rgb = RGBColor(0, 86, 63)
        return heading

    def _add_table(self, doc, headers, data):
        """Add a table to the document"""
        table = doc.add_table(rows=1, cols=len(headers))
        table.style = 'Light Grid Accent 1'
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        
        # Add header row
        header_cells = table.rows[0].cells
        for i, header in enumerate(headers):
            header_cells[i].text = header
            header_cells[i].paragraphs[0].runs[0].bold = True
            header_cells[i].paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
        
        # Add data rows
        for row_data in data:
            row_cells = table.add_row().cells
            for i, cell_data in enumerate(row_data):
                row_cells[i].text = str(cell_data)
                row_cells[i].paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.LEFT
        
        return table

    def _add_code_block(self, doc, code, language="json"):
        """Add a code block to the document"""
        # Add a paragraph with monospace font
        p = doc.add_paragraph()
        p.style = 'Normal'
        run = p.add_run(code)
        run.font.name = 'Courier New'
        run.font.size = Pt(10)
        
        # Add a light gray background
        shading_elm = p._element.get_or_add_pPr()
        shading_elm.append(self._create_shading_element())
        
        return p

    def _create_shading_element(self):
        """Create XML element for shading"""
        from docx.oxml import parse_xml
        from docx.oxml.ns import nsdecls
        
        shading = parse_xml(r'<w:shd {} w:fill="F5F5F5"/>'.format(nsdecls('w')))
        return shading

    def generate_docx(self, filename="ana_muslim_api_documentation.docx"):
        """Generate DOCX documentation"""
        
        # Create document
        doc = Document()
        
        # Set document properties
        doc.core_properties.title = f"{self.api_name} Documentation"
        doc.core_properties.author = "Ana Muslim Development Team"
        doc.core_properties.subject = "API Documentation"
        doc.core_properties.keywords = "API, Quran, Hadith, Muslim, Laravel"
        doc.core_properties.comments = f"Generated on {self.current_date}"
        
        # Title page
        self._add_header(doc, f"📚 {self.api_name}", 0)
        doc.add_paragraph(f"Version: {self.version}")
        doc.add_paragraph(f"Base URL: {self.base_url}")
        doc.add_paragraph(f"Documentation Generated: {self.current_date}")
        doc.add_page_break()
        
        # Table of Contents
        self._add_header(doc, "Table of Contents", 1)
        toc = doc.add_paragraph()
        toc.add_run("1. Introduction\n")
        toc.add_run("2. Authentication\n")
        toc.add_run("3. Quran Endpoints\n")
        toc.add_run("4. Hadith Endpoints\n")
        toc.add_run("5. Response Examples\n")
        toc.add_run("6. Status Codes\n")
        doc.add_page_break()
        
        # 1. Introduction
        self._add_header(doc, "1. Introduction", 1)
        intro = doc.add_paragraph()
        intro.add_run("The Ana Muslim API provides comprehensive access to Quranic verses and Hadith collections. This RESTful API allows developers to build Islamic applications, websites, and services with authenticated access to religious texts.")
        
        doc.add_paragraph("Key Features:")
        features = doc.add_paragraph()
        features.add_run("• Complete Quran with all Surahs, Ayahs, and Juz\n")
        features.add_run("• Multiple Hadith collections (Bukhari, Muslim, etc.)\n")
        features.add_run("• Search functionality for both Quran and Hadith\n")
        features.add_run("• Pagination support for large datasets\n")
        features.add_run("• User authentication with Laravel Sanctum\n")
        features.add_run("• Admin CRUD operations for hadith management\n")
        
        doc.add_page_break()
        
        # 2. Authentication
        self._add_header(doc, "2. Authentication", 1)
        auth_note = doc.add_paragraph()
        auth_note.add_run("Authentication is handled using Laravel Sanctum. Most endpoints are public, but some require authentication tokens.")
        auth_note.add_run("\n\nTo authenticate:")
        steps = doc.add_paragraph()
        steps.add_run("1. Register a new user at /api/register\n")
        steps.add_run("2. Login at /api/login to receive a token\n")
        steps.add_run("3. Include the token in Authorization header: Bearer {token}\n")
        
        # Authentication table
        auth_headers = ["Method", "Endpoint", "Controller", "Description", "Auth", "Parameters"]
        auth_data = []
        for route in self.routes["authentication"]:
            auth_data.append([
                route["method"],
                route["endpoint"],
                route["controller"],
                route["description"],
                route["auth"],
                ", ".join(route["params"]) if route["params"] else "None"
            ])
        
        self._add_table(doc, auth_headers, auth_data)
        doc.add_paragraph()
        
        doc.add_page_break()
        
        # 3. Quran Endpoints
        self._add_header(doc, "3. Quran Endpoints", 1)
        quran_intro = doc.add_paragraph()
        quran_intro.add_run("The Quran endpoints provide access to the complete text of the Quran, organized by Juz (parts), Surahs (chapters), and Ayahs (verses). All Quran endpoints are public and do not require authentication.")
        
        # Quran table
        quran_headers = ["Method", "Endpoint", "Controller", "Description", "Parameters"]
        quran_data = []
        for route in self.routes["quran"]:
            quran_data.append([
                route["method"],
                route["endpoint"],
                route["controller"],
                route["description"],
                ", ".join(route["params"]) if route["params"] else "None"
            ])
        
        self._add_table(doc, quran_headers, quran_data)
        doc.add_paragraph()
        
        doc.add_page_break()
        
        # 4. Hadith Endpoints
        self._add_header(doc, "4. Hadith Endpoints", 1)
        hadith_intro = doc.add_paragraph()
        hadith_intro.add_run("Hadith endpoints provide access to collections of prophetic traditions. Most endpoints are public, but CRUD operations require admin authentication.")
        
        # Hadith Collections table
        self._add_header(doc, "4.1 Collections Endpoints", 2)
        coll_headers = ["Method", "Endpoint", "Controller", "Description", "Auth", "Parameters"]
        coll_data = []
        for route in self.routes["hadith"][:6]:  # First 6 are collection endpoints
            coll_data.append([
                route["method"],
                route["endpoint"],
                route["controller"],
                route["description"],
                route["auth"],
                ", ".join(route["params"]) if route["params"] else "None"
            ])
        
        self._add_table(doc, coll_headers, coll_data)
        doc.add_paragraph()
        
        # Public Hadith Endpoints
        self._add_header(doc, "4.2 Public Hadith Endpoints", 2)
        pub_headers = ["Method", "Endpoint", "Controller", "Description", "Auth", "Parameters"]
        pub_data = []
        for route in self.routes["hadith"][6:13]:  # Public hadith endpoints
            pub_data.append([
                route["method"],
                route["endpoint"],
                route["controller"],
                route["description"],
                route["auth"],
                ", ".join(route["params"]) if route["params"] else "None"
            ])
        
        self._add_table(doc, pub_headers, pub_data)
        doc.add_paragraph()
        
        # Admin Hadith Endpoints
        self._add_header(doc, "4.3 Admin Hadith Endpoints (Protected)", 2)
        admin_note = doc.add_paragraph()
        admin_note.add_run("These endpoints require admin authentication and are used for managing the hadith database.")
        
        admin_headers = ["Method", "Endpoint", "Controller", "Description", "Auth", "Parameters"]
        admin_data = []
        for route in self.routes["hadith"][13:]:  # Admin endpoints
            admin_data.append([
                route["method"],
                route["endpoint"],
                route["controller"],
                route["description"],
                route["auth"],
                ", ".join(route["params"]) if route["params"] else "None"
            ])
        
        self._add_table(doc, admin_headers, admin_data)
        doc.add_page_break()
        
        # 5. Response Examples
        self._add_header(doc, "5. Response Examples", 1)
        
        # Login Example
        self._add_header(doc, "5.1 Login Request & Response", 2)
        doc.add_paragraph("Request:")
        self._add_code_block(doc, json.dumps(self.examples["login_request"], indent=2))
        
        doc.add_paragraph("Response (200 OK):")
        self._add_code_block(doc, json.dumps(self.examples["login_response"], indent=2))
        
        # Ayah Example
        self._add_header(doc, "5.2 Get Ayah Example", 2)
        doc.add_paragraph("GET /api/ayah/Al-Fatihah/1")
        doc.add_paragraph("Response:")
        self._add_code_block(doc, json.dumps(self.examples["ayah_response"], indent=2))
        
        # Hadith Example
        self._add_header(doc, "5.3 Get Hadith Example", 2)
        doc.add_paragraph("GET /api/hadiths/1")
        doc.add_paragraph("Response:")
        self._add_code_block(doc, json.dumps(self.examples["hadith_response"], indent=2))
        
        # Error Example
        self._add_header(doc, "5.4 Error Response Example", 2)
        doc.add_paragraph("Response (401 Unauthorized):")
        self._add_code_block(doc, json.dumps(self.examples["error_response"], indent=2))
        
        doc.add_page_break()
        
        # 6. Status Codes
        self._add_header(doc, "6. HTTP Status Codes", 1)
        status_headers = ["Code", "Description"]
        status_data = [[code, desc] for code, desc in self.status_codes.items()]
        self._add_table(doc, status_headers, status_data)
        
        # Conclusion
        self._add_header(doc, "Conclusion", 1)
        conclusion = doc.add_paragraph()
        conclusion.add_run(f"This documentation covers all available endpoints in the {self.api_name}. For support or questions, please contact the development team.")
        
        # Save document
        doc.save(filename)
        print(f"✅ Documentation generated: {filename}")
        return filename

    def generate_markdown(self, filename="API_DOCUMENTATION.md"):
        """Generate Markdown documentation as backup"""
        md = f"""# 📚 {self.api_name} Documentation
        
**Version**: {self.version}  
**Base URL**: `{self.base_url}`  
**Last Updated**: {self.current_date}

## 🔐 Authentication

| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
"""
        # Authentication routes
        for route in self.routes["authentication"]:
            params = ", ".join(route["params"]) if route["params"] else "None"
            md += f"| `{route['method']}` | `{route['endpoint']}` | `{route['controller']}` | {route['description']} | {route['auth']} | {params} |\n"

        md += """
## 📖 Quran Endpoints

| Method | Endpoint | Controller | Description | Parameters |
|--------|----------|------------|-------------|------------|
"""
        # Quran routes
        for route in self.routes["quran"]:
            params = ", ".join(route["params"]) if route["params"] else "None"
            md += f"| `{route['method']}` | `{route['endpoint']}` | `{route['controller']}` | {route['description']} | {params} |\n"

        md += """
## 📜 Hadith Endpoints

### Collections
| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
"""
        # Hadith collections
        for route in self.routes["hadith"][:6]:
            params = ", ".join(route["params"]) if route["params"] else "None"
            md += f"| `{route['method']}` | `{route['endpoint']}` | `{route['controller']}` | {route['description']} | {route['auth']} | {params} |\n"

        md += """
### Public Hadiths
| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
"""
        # Public hadiths
        for route in self.routes["hadith"][6:13]:
            params = ", ".join(route["params"]) if route["params"] else "None"
            md += f"| `{route['method']}` | `{route['endpoint']}` | `{route['controller']}` | {route['description']} | {route['auth']} | {params} |\n"

        md += """
### Admin Hadiths (Protected)
| Method | Endpoint | Controller | Description | Auth | Parameters |
|--------|----------|------------|-------------|------|------------|
"""
        # Admin hadiths
        for route in self.routes["hadith"][13:]:
            params = ", ".join(route["params"]) if route["params"] else "None"
            md += f"| `{route['method']}` | `{route['endpoint']}` | `{route['controller']}` | {route['description']} | {route['auth']} | {params} |\n"

        md += """
## 📋 Status Codes

| Code | Description |
|------|-------------|
"""
        for code, desc in self.status_codes.items():
            md += f"| {code} | {desc} |\n"

        # Save markdown
        with open(filename, 'w', encoding='utf-8') as f:
            f.write(md)
        print(f"✅ Markdown documentation generated: {filename}")
        return filename


# Main execution
if __name__ == "__main__":
    generator = APIDocumentationGenerator()
    
    # Generate DOCX documentation
    docx_file = generator.generate_docx()
    
    # Generate Markdown documentation as backup
    md_file = generator.generate_markdown()
    
    print("\n📄 Documentation generation complete!")
    print(f"📘 DOCX: {docx_file}")
    print(f"📝 Markdown: {md_file}")